<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Task;

class TaskAssigned extends Notification
{
    use Queueable;

    public $task;

    // ✅ Constructeur qui initialise la tâche
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nouvelle tâche assignée')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Une nouvelle tâche vous a été assignée :')
         ->line('Titre : ' . mb_substr($this->task->title, 0, 50))


            ->action('Voir la tâche', url('/tasks/' . $this->task->id))
            ->line('Merci de traiter cette tâche dès que possible.');
    }

    public function toArray($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
        ];
    }
}
