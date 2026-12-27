<?php

namespace App\Http\Requests\Site;

use App\Support\SafeUrl;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;

class ContactRequest extends FormRequest
{
    /** Humans need at least this long to fill in the form. */
    public const MIN_SECONDS = 3;

    /** Forms older than this must be reloaded. */
    public const MAX_SECONDS = 7200;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:191'],
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['name' => 'full name', 'email' => 'email address'];
    }

    /**
     * Signs of an automated submission: the hidden "website" field is filled in,
     * or the signed form timestamp is missing, forged, too fresh or expired.
     */
    public function isSpam(): bool
    {
        if (filled($this->input('website'))) {
            return true;
        }

        try {
            $startedAt = (int) Crypt::decryptString((string) $this->input('form_token'));
        } catch (DecryptException) {
            return true;
        }

        $elapsed = now()->timestamp - $startedAt;

        return $elapsed < self::MIN_SECONDS || $elapsed > self::MAX_SECONDS;
    }

    /** Value for the hidden form_token field. */
    public static function token(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }

    /** Validation errors return to the page the form was on, never to another site named in the Referer header. */
    protected function getRedirectUrl(): string
    {
        return SafeUrl::previous(route('contact.create'));
    }
}
