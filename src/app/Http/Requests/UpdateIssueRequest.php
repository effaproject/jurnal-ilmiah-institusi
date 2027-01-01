<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Unique;

class UpdateIssueRequest extends StoreIssueRequest
{
    protected function uniqueVolumeNumberRule(): Unique
    {
        return parent::uniqueVolumeNumberRule()->ignore($this->route('issue'));
    }
}
