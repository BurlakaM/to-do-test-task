<script setup>
import { ref, watch, defineEmits, defineProps } from 'vue'

const props = defineProps({
    task: {
        type: Object,
        default: null
    },
    show: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits(['save', 'close'])

const title = ref('')

watch(() => props.task, (newTask) => {
    title.value = newTask ? newTask.title : ''
}, { immediate: true })

const save = () => {
    emit('save', title.value)
}
</script>

<template>
    <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-lg w-96">
            <h3 class="text-lg font-bold mb-4 text-black">
                {{ props.task ? 'Edit Task' : 'New Task' }}
            </h3>

            <input
                v-model="title"
                type="text"
                placeholder="Task title"
                class="w-full p-2 border rounded mb-4 text-black placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
            />

            <div class="flex justify-end space-x-2">
                <button class="px-3 py-1 border rounded text-black" @click="$emit('close')">Cancel</button>
                <button class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600" @click="save">
                    Save
                </button>
            </div>
        </div>
    </div>
</template>
