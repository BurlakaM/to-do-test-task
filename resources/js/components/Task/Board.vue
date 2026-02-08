<script setup>
import { ref, watchEffect } from 'vue'
import draggable from 'vuedraggable'
import axios from 'axios'
import Modal from './Modal.vue'

const props = defineProps({
    tasks: { type: Array, default: () => [] },
    statuses: { type: Array, default: () => [] }
})

const columns = ref({})
const showModal = ref(false)
const modalTask = ref(null)

watchEffect(() => {
    if (!props.tasks || !props.statuses) return
    props.statuses.forEach(s => {
        columns.value[s.value] = Array.isArray(props.tasks)
            ? props.tasks.filter(t => t.status === s.value)
            : []
    })
})

const openModal = (task = null) => {
    modalTask.value = task
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
    modalTask.value = null
}

const saveTask = async (title) => {
    try {
        let res
        if (modalTask.value) {
            res = await axios.patch(`/tasks/${modalTask.value.id}`, { title })
        } else {
            res = await axios.post('/tasks', { title, status: 'todo', order: 0 })
        }

        const idx = props.tasks.findIndex(t => t.id === res.data.id)
        if (idx !== -1) props.tasks[idx] = res.data
        else props.tasks.push(res.data)

        closeModal()
    } catch (e) {
        console.error(e)
    }
}

const onChange = async (evt, status) => {
    const { added, moved } = evt

    if (added || moved) {
        const columnTasks = columns.value[status] || []

        for (let i = 0; i < columnTasks.length; i++) {
            const task = columnTasks[i]
            if (task.order !== i) {
                task.order = i
                await axios.patch(`/tasks/${task.id}`, {
                    order: i,
                    status: status
                })
            }
        }
    }
}


</script>
<template>
    <div class="mb-4 flex justify-end">
        <button
            class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm"
            @click="openModal(null)"
        >
            + Add Task
        </button>
    </div>

    <div class="grid grid-cols-4 gap-6">
        <div v-for="status in props.statuses || []" :key="status.value" class="bg-gray-100 p-4 rounded">
            <h2 class="font-bold mb-4 uppercase text-black">{{ status.label }}</h2>

            <draggable
                :list="columns[status.value] || []"
                group="tasks"
                item-key="id"
                @change="e => onChange(e, status.value)"
            >
                <template #item="{ element }">
                    <div
                        class="bg-white p-3 mb-2 rounded shadow cursor-pointer text-black hover:bg-blue-500 hover:text-white"
                        @click="openModal(element)"
                    >
                        {{ element.title }}
                    </div>
                </template>
            </draggable>
        </div>
    </div>

    <Modal
        :task="modalTask"
        :show="showModal"
        @close="closeModal"
        @save="saveTask"
    />
</template>
