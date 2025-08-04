<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use App\Models\SettingsEmail;
use Illuminate\Queue\SerializesModels;

class MailNotify extends Mailable
{
    use Queueable, SerializesModels;

    private $data = [];

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        Log::info($this->data);
        if ($this->data['action'] == 'bantuan') {
            $data = $this->from($this->data['from_mail'], $this->data['subject']);
        } else {
            $data = $this->from(env('MAIL_FROM_ADDRESS'), $this->data['subject']);
        }
        $data = $data->subject($this->data['judul']);
        if ($this->data['action'] == 'verifikasi') {
            $data = $data->view('emails.verifikasi')->with('data', $this->data);
        }
        if ($this->data['action'] == 'permintaan_wd') {
            $data_setting_email = SettingsEmail::where('apps', 'permintaan_wd');
            $text_permintaan_wd_1 = (clone $data_setting_email)->where('param', 'text_permintaan_wd_1')->first();
            $this->data['text_permintaan_wd_1'] = $text_permintaan_wd_1;
            $text_permintaan_wd_2 = (clone $data_setting_email)->where('param', 'text_permintaan_wd_2')->first();
            $this->data['text_permintaan_wd_2'] = $text_permintaan_wd_2;
            $text_permintaan_wd_3 = (clone $data_setting_email)->where('param', 'text_permintaan_wd_3')->first();
            $this->data['text_permintaan_wd_3'] = $text_permintaan_wd_3;
            $text_permintaan_wd_4 = (clone $data_setting_email)->where('param', 'text_permintaan_wd_4')->first();
            $this->data['text_permintaan_wd_4'] = $text_permintaan_wd_4;
            $text_permintaan_wd_5 = (clone $data_setting_email)->where('param', 'text_permintaan_wd_5')->first();
            $this->data['text_permintaan_wd_5'] = $text_permintaan_wd_5;
            $icon_permintaan_wd = (clone $data_setting_email)->where('param', 'icon_permintaan_wd')->first();
            $this->data['icon_permintaan_wd'] = $icon_permintaan_wd;
            $data = $data->view('emails.permintaan_wd')->with('data', $this->data);
        }
        if ($this->data['action'] == 'bantuan') {
            $data = $data->view('emails.bantuan')->with('data', $this->data);
        }
        if ($this->data['action'] == 'register') {
            $data_setting_email = SettingsEmail::where('apps', 'register');
            $text_register_1 = (clone $data_setting_email)->where('param', 'text_register_1')->first();
            $this->data['text_register_1'] = $text_register_1;
            $text_register_2 = (clone $data_setting_email)->where('param', 'text_register_2')->first();
            $this->data['text_register_2'] = $text_register_2;
            $text_register_3 = (clone $data_setting_email)->where('param', 'text_register_3')->first();
            $this->data['text_register_3'] = $text_register_3;
            $text_register_4 = (clone $data_setting_email)->where('param', 'text_register_4')->first();
            $this->data['text_register_4'] = $text_register_4;
            $text_register_5 = (clone $data_setting_email)->where('param', 'text_register_5')->first();
            $this->data['text_register_5'] = $text_register_5;
            $icon_register = (clone $data_setting_email)->where('param', 'icon_register')->first();
            $this->data['icon_register'] = $icon_register;
            $data = $data->view('emails.registrasi')->with('data', $this->data);
        }
        if ($this->data['action'] == 'resend_aktivasi') {
            $data = $data->view('emails.resend_aktivasi')->with('data', $this->data);
        }
        if ($this->data['action'] == 'send_forgot_password') {
            $data = $data->view('emails.send_forgot_password')->with('data', $this->data);
        }
        if ($this->data['action'] == 'custom_free') {
            $data = $data->view('emails.custom_free')->with('data', $this->data);
        }

        return $data;
    }
}
