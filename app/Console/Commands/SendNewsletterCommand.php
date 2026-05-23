<?php

namespace App\Console\Commands;

use App\Models\Subscriber;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendNewsletterCommand extends Command
{
    protected $signature = 'newsletter:send {subject} {message}';
    protected $description = 'Send newsletter to all subscribers';

    public function handle()
    {
        $subject = $this->argument('subject');
        $message = $this->argument('message');
        
        $subscribers = Subscriber::active()->get();
        
        if ($subscribers->isEmpty()) {
            $this->error('Нет активных подписчиков');
            return 1;
        }
        
        $this->info("Начинаем рассылку для {$subscribers->count()} подписчиков...");
        
        foreach ($subscribers as $subscriber) {
            // Здесь будет отправка email
            // Mail::to($subscriber->email)->send(new NewsletterMail($subject, $message));
            
            $this->info("Отправлено на: {$subscriber->email}");
        }
        
        $this->info("Рассылка завершена!");
        return 0;
    }
}