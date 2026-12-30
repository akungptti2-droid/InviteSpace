<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    /** @param list<string> $allowed */
    protected function rejectUnexpectedFields(Request $request, array $allowed): void
    {
        $unexpected = array_diff(array_keys($request->all()), $allowed, ['_token', '_method']);
        if ($unexpected) {
            throw ValidationException::withMessages(array_fill_keys($unexpected, 'Kolom ini tidak dapat diubah melalui formulir ini.'));
        }
    }
}
