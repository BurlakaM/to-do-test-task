<?php

namespace App\Enums;
enum TaskStatus: string
{
    case TODO = 'todo';
    case IN_PROGRESS = 'in_progress';
    case in_review = 'in_review';
    case DONE = 'done';


    public function getLabel(): ?string
    {
        return match ($this) {
            self::TODO => 'Todo',
            self::IN_PROGRESS => 'In progress',
            self::in_review => 'In review',
            self::DONE => 'Done',
        };
    }
    public static function toArray(): array
    {
        return array_map(fn($case) => [
            'value' => $case->value,
            'label' => $case->getLabel()
        ], self::cases());
    }



}
