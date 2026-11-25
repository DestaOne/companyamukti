<?php

namespace App\Http\Requests\Auth;

use App\Services\LoginThrottleService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @throws ValidationException
     */
    public function authenticate(LoginThrottleService $throttle): void
    {
        $locked = $throttle->lockedSeconds($this->ip());

        if ($locked > 0) {
            throw $this->lockedException($locked);
        }

        if (Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            $throttle->clear($this->string('email'), $this->ip());

            return;
        }

        $locked = $throttle->recordFailure($this->string('email'), $this->ip());

        throw $locked > 0
            ? $this->lockedException($locked)
            : ValidationException::withMessages(['email' => 'Email atau kata sandi salah.']);
    }

    private function lockedException(int $seconds): ValidationException
    {
        return ValidationException::withMessages([
            'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.$seconds.' detik.',
        ]);
    }
}
