<div
    style="background-image: url('{{ asset('donate-background.jpg') }}');"
    class="flex min-h-[calc(100vh-80px)] justify-center bg-[length:100%_auto] bg-center bg-no-repeat px-[7%] py-10 lg:justify-end"
>
    <section class="h-fit w-2/5 rounded-xl bg-white p-11 text-[#003755]">
        <h1 class="mb-6 text-5xl font-bold">Donate</h1>

        <div class="flex">
            <button
                type="button"
                wire:click="selectFrequency('one_time')"
                aria-pressed="{{ $frequency === 'one_time' ? 'true' : 'false' }}"
                class="flex-1 cursor-pointer p-4 text-xl sm:text-2xl font-bold
                {{ $frequency === 'one_time' ? 'bg-heather' : 'bg-white' }}"
            >
                One-time
            </button>

            <button
                type="button"
                wire:click="selectFrequency('monthly')"
                aria-pressed="{{ $frequency === 'monthly' ? 'true' : 'false' }}"
                class="flex-1 cursor-pointer p-4 text-xl sm:text-2xl font-bold
                {{ $frequency === 'monthly' ? 'bg-heather' : 'bg-white' }}"
            >
                Monthly
            </button>
        </div>

        <form wire:submit="donate" novalidate class="flex flex-col gap-6 bg-heather p-6">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="firstName" class="text-sm font-bold"> First name </label>

                    <input
                        id="firstName"
                        name="firstName"
                        type="text"
                        autocomplete="given-name"
                        placeholder="Enter your first name"
                        @if (auth()->check() && auth()->user()->firstName)
                            value="{{ auth()->user()->firstName }}"
                        @else
                            value="{{ old('firstName') }}"
                        @endif

                        required
                        aria-invalid="{{ $errors->has('firstName') ? 'true' : 'false' }}"
                        @if ($errors->has('firstName'))
                            aria-describedby="firstName-error"
                        @endif
                        class="w-full min-w-0 rounded border border-[#003755] bg-[#FFFFFF] p-3"
                    />

                    @error('firstName')
                        <p id="firstName-error" role="alert" class="text-sm font-medium text-[#000000]">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="lastName" class="text-sm font-bold"> Last name </label>

                    <input
                        id="lastName"
                        name="lastName"
                        type="text"
                        autocomplete="family-name"
                        placeholder="Enter your last name"
                        @if (auth()->check() && auth()->user()->lastName)
                            value="{{ auth()->user()->lastName }}"
                        @else
                            value="{{ old('lastName') }}"
                        @endif
                        required
                        aria-invalid="{{ $errors->has('lastName') ? 'true' : 'false' }}"
                        @if ($errors->has('lastName'))
                            aria-describedby="lastName-error"
                        @endif
                        class="w-full min-w-0 rounded border border-[#003755] bg-[#FFFFFF] p-3"
                    />

                    @error('lastName')
                        <p id="lastName-error" role="alert" class="text-sm font-medium text-[#000000]">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="email" class="text-sm font-bold"> Email address </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    placeholder="Enter your email"
                    @if (auth()->check())
                        value="{{ auth()->user()->email }}"
                    @else
                        value="{{ old('email') }}"
                    @endif
                    required
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @if ($errors->has('email'))
                        aria-describedby="email-error"
                    @endif
                    class="w-full rounded border border-[#003755] bg-[#FFFFFF] p-3"
                />

                @error('email')
                    <p id="email-error" role="alert" class="text-sm font-medium text-[#000000]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="country" class="text-sm font-bold"> Place of residence </label>
                <select
                    id="country"
                    name="country"
                    wire:model.live="countryId"
                    required
                    class="w-full cursor-pointer rounded border border-[#003755] bg-[#FFFFFF] p-3"
                >
                    <option value="">Select your country</option>

                    @foreach ($countries as $country)
                        <option value="{{ $country['id'] }}">
                            {{ $country['name'] }}
                        </option>
                    @endforeach
                </select>

                @error('country')
                    <p id="country-error" role="alert" class="text-sm font-medium text-[#000000]">{{ $message }}</p>
                @enderror
            </div>


            <div class="flex flex-col gap-2" wire:ignore wire:key="test-{{ $country['id'] }}">
                <label for="amount" class="text-sm font-bold"> Donation amount </label>
                {{ $country['name'] }}
                <div class="grid grid-cols-3 gap-3">
                    @foreach ([10, 25, 50] as $option)
                        <button
                            type="button"
                            wire:click="selectAmount({{ $option }})"
                            aria-pressed="{{ $amount == $option ? 'true' : 'false' }}"
                            class="cursor-pointer rounded border
                               border-[#718b95] px-2 py-4
                               text-sm transition-colors
                               {{
$amount == $option
                                   ? 'bg-[#003b50] text-white'
                                   : 'bg-white text-[#003b50]'
}}"
                        >
                            {{ $option }} {{ $currency }}
                        </button>

                    @endforeach
                </div>
                <div
                    class="flex items-center rounded border border-[#718b95] bg-white focus-within:ring-2 focus-within:ring-[#003b50]"
                >
                    <span class="pl-4 text-sm font-medium"> {{ $currency }} </span>

                    <input
                        id="amount"
                        name="amount"
                        type="number"
                        wire:model.live.debounce.300ms="amount"
                        placeholder="Enter amount"
                        min="1"
                        step="0.01"
                        class="w-full min-w-0 bg-transparent p-4 outline-none"
                        required
                        aria-invalid="{{ $errors->has('amount') ? 'true' : 'false' }}"
                        @if ($errors->has('amount'))
                            aria-describedby="amount-error"
                        @endif
                    />
                </div>
                @error('amount')
                    <p id="amount-error" role="alert" class="text-sm font-medium text-[#000000]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                        'ideal' => 'iDEAL',
                        'paypal' => 'PayPal',
                        'maestro' => 'Maestro'
                    ]
                    as $method => $label)
                    <button
                        type="button"
                        wire:click="selectPaymentMethod('{{ $method }}')"
                        aria-pressed="{{ $paymentMethod === $method ? 'true' : 'false' }}"
                        class="flex h-20 min-w-0 cursor-pointer
                               items-center justify-center
                               rounded border p-2 transition-colors
                               {{
$paymentMethod === $method
                                   ? 'border-[#003b50] bg-cyan-100 ring-1 ring-[#003b50]'
                                   : 'border-[#718b95] bg-white'
}}"
                    >
                        <img
                            src="{{ asset($method . '.png') }}"
                            alt="{{ $label }}"
                            class="h-12 w-full object-contain"
                        />
                    </button>

                @endforeach

                <button
                    type="button"
                    disabled
                    class="flex h-20 items-center justify-center rounded border border-[#718b95] bg-white p-2 text-sm"
                >
                    +3 more
                </button>
            </div>
            @error('paymentMethod')
                <p role="alert" class="text-sm font-medium text-[#000000]">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                class="w-full cursor-pointer rounded-xl bg-[#01CBE1] py-5 text-xl font-bold text-white transition-colors hover:bg-[#00aabb]"
            >
                Donate now
            </button>
        </form>
    </section>
</div>
