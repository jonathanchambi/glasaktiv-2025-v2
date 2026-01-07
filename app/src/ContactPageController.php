<?php

namespace App;

use SilverStripe\CMS\Controllers\ContentController;
use SilverStripe\Core\Environment;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\CompositeField;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FormAction;
use SilverStripe\Control\Email\Email;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;

class ContactPageController extends \PageController
{
    private static $allowed_actions = [
        'ContactForm'
    ];

    public function ContactForm()
    {
        $fields = FieldList::create(
            DropdownField::create('Salutation', 'Anrede', [
                'Herr' => 'Herr',
                'Frau' => 'Frau',
                'Divers' => 'Divers'
            ])->addExtraClass('floating-label required-field'),
            TextField::create('Name', 'Name')
                ->addExtraClass('floating-label required-field'),
            EmailField::create('Email', 'Email')
                ->addExtraClass('floating-label required-field'),
            TextField::create('Phone', 'Telefonnummer')
                ->addExtraClass('floating-label '),
            TextField::create('Subject', 'Betreff')
                ->addExtraClass('floating-label required-field'),
            TextareaField::create('Message', 'Ihre Nachricht')
                ->addExtraClass('floating-label required-field'),
            CompositeField::create(
                CheckboxField::create('GDPRAccepted', '')
                    ->setAttribute("id", "privacy-policy-accept")
                    ->addExtraClass("privacy-policy-checkbox"),
                LiteralField::create(
                    'GDPRLabel',
                    '<label class="privacy-policy-label" for="privacy-policy-accept">' . $this->GDPRTextWithLink() . '</label>'
                ),
            )->addExtraClass("privacy-policy")
        );

        $actions = FieldList::create(
            FormAction::create('sendContactForm', 'Send Message')
        );

        $required = RequiredFieldsValidator::create([
            'Salutation', 'Name', 'Email', 'Subject', 'Message', 'GDPRAccepted'
        ]);

        return Form::create($this, 'ContactForm', $fields, $actions, $required);
    }

    public function sendContactForm($data, Form $form, HTTPRequest $request)
    {
        $email = Email::create()
            ->setTo($this->ContactEmail)
            ->setFrom($this->ContactEmail)
            ->setSubject('New contact form message: ' . $data['Subject'])
            ->setBody(
                "Salutation: {$data['Salutation']}\n" .
                "Name: {$data['Name']}\n" .
                "Email: {$data['Email']}\n" .
                "Phone: {$data['Phone']}\n" .
                "Subject: {$data['Subject']}\n\n" .
                "Message:\n{$data['Message']}\n\n" .
                "DSGVO akzeptiert: " . (!empty($data['GDPRAccepted']) ? 'Ja' : 'Nein')
            );
        $email->send();

        $SuccessMessage = $this->SuccessMessage ? $this->SuccessMessage : 'Thank you, your message has been sent.';

        $form->sessionMessage($SuccessMessage, 'good');

        return $this->redirectBack();
    }

    private function GDPRTextWithLink()
    {
        $link = $this->GDPRPage()->exists()
            ? '<a href="' . $this->GDPRPage()->Link() . '" target="_blank">Datenschutzerklärung</a>'
            : '<a href="#" target="_blank">Datenschutzerklärung</a>';

        return str_replace('{{link}}', $link, $this->GDPRText);
    }

    public function GoogleMapsApiKey()
    {
        return Environment::getEnv('GOOGLE_MAPS_API_KEY');
    }
}

