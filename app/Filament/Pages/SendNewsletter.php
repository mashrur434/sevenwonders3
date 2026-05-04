<?php

namespace App\Filament\Pages;

use App\Mail\NewsMail;
use App\Models\Subscriber;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Mail;

class SendNewsletter extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected string $view = 'filament.pages.send-newsletter';

    protected static ?string $navigationLabel = 'Send Newsletter';

     public ?array $data = [];

    // REMOVE $message property (Filament handles state)

    protected function getFormSchema(): array
    {
        return [
            Textarea::make('message')
                ->label('Newsletter Message')
                ->required()
                ->minLength(10)
                ->rows(8),
        ];
    }

   public function send()
{
    $data = $this->form->getState();

    foreach (Subscriber::all() as $subscriber) {

        Mail::to($subscriber->email)
            ->send(new NewsMail($data['message']));
    }

    Notification::make()
        ->title('Newsletter sent successfully')
        ->success()
        ->send();

    $this->form->fill();
}
    public function getFormStatePath(): ?string
{
    return 'data';
}
}