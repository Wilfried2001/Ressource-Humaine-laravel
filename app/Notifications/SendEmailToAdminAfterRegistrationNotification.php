<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendEmailToAdminAfterRegistrationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $code;
    public $email;
    public function __construct($codeTosend, $sendToemail) // $codeTosend, $sendToemail sont celle du parents 
    {//  public $code public $email elles sont publique pour qu'on puisse avoir acces a ses variables jusqu'au methodes qui sont en dessous
        //
        $this->code = $codeTosend;   
        $this->email = $sendToemail;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Creation de compte administrateur')
            ->line('Bonjour')
            ->line('Votre compte a ete crée avec succes sur la plateforme de gestion de salaire et d\'employer')
            ->line('Cliquez sur le bouton ci dessous pour valider votre compte')
            ->line('Saisissez le code : ' . $this->code . ' et renseignez le dans le formulaire qui apparaitra lorsque vous cliquerez sur le bouton ci dessous ' )
            ->action('Cliquer ici', url('/validate-account/'. $this->email))
            ->line('Merci d\'utiliser nos services!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}