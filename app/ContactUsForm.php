<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class ContactUsForm extends Model
{
    public function storeContact($object)
    {
        return DB::transaction(function () use ($object)
        {
            $contact = new ContactUsForm;

            $contact->name          = $object['name'];
            $contact->email         = $object['email'];
            $contact->contact       = $object['contact'];
            $contact->message       = $object['message'];

            $contact->save();

            return with($contact);
        });
    }
}
