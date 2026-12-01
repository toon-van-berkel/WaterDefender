<div class="flex min-h-[calc(100vh-80px)]
            justify-center lg:justify-end
            bg-[url('/images/donate-background.jpg')]
            bg-cover bg-center px-[7%] py-10">

    <section class="h-fit w-full max-w-xl rounded-xl
                    bg-white p-6 sm:p-12 lg:p-20 text-[#003b50]">

        <h1 class="mb-6 text-5xl font-bold">
            Donate
        </h1>

        <!-- Donation frequency -->

        <div class="flex">

            <button
                type="button"
                wire:click="selectFrequency('one_time')"
                aria-pressed="{{ $frequency === 'one_time' ? 'true' : 'false' }}"
                class="flex-1 cursor-pointer p-4 text-xl sm:text-2xl font-bold
                {{ $frequency === 'one_time' ? 'bg-gray-200' : 'bg-white' }}"
            >
                One-time
            </button>

            <button
                type="button"
                wire:click="selectFrequency('monthly')"
                aria-pressed="{{ $frequency === 'monthly' ? 'true' : 'false' }}"
                class="flex-1 cursor-pointer p-4 text-xl sm:text-2xl font-bold
                {{ $frequency === 'monthly' ? 'bg-gray-200' : 'bg-white' }}"
            >
                Monthly
            </button>

        </div>

        <div class="flex flex-col gap-6 bg-gray-200 p-6">

            <!-- Personal information -->

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <input
                    type="text"
                    aria-label="First name"
                    placeholder="First name"
                    class="w-full min-w-0 rounded border
                           border-[#718b95] bg-white p-3"
                >

                <input
                    type="text"
                    aria-label="Last name"
                    placeholder="Last name"
                    class="w-full min-w-0 rounded border
                           border-[#718b95] bg-white p-3"
                >

            </div>

            <!-- Email -->

            <input
                type="email"
                aria-label="Email"
                placeholder="Email"
                class="w-full rounded border
                       border-[#718b95] bg-white p-3"
            >

            <!-- Place of residence -->

            <select
                wire:model="country"
                aria-label="Place of residence"
                class="w-full cursor-pointer rounded border
                       border-[#718b95] bg-white p-3"
            >
                <option value="">Place of residence</option>
                <option value="NL">Netherlands</option>
                <option value="BE">Belgium</option>
                <option value="DE">Germany</option>
                <option value="FR">France</option>
                <option value="GB">United Kingdom</option>
                <option value="ES">Spain</option>
                <option value="US">United States</option>
                <option value="other">Other</option>
            </select>

            <!-- Predefined donation amounts -->

            <div class="grid grid-cols-3 gap-3">

                @foreach ([10, 25, 50] as $option)

                    <button
                        type="button"
                        wire:click="selectAmount({{ $option }})"
                        aria-pressed="{{ $amount == $option ? 'true' : 'false' }}"
                        class="cursor-pointer rounded border
                               border-[#718b95] px-2 py-4
                               text-sm transition-colors
                               {{ $amount == $option
                                   ? 'bg-[#003b50] text-white'
                                   : 'bg-white text-[#003b50]' }}"
                    >
                        {{ $option }} EURO
                    </button>

                @endforeach

            </div>

            <!-- Custom donation amount -->

            <div class="flex items-center rounded
                        border border-[#718b95] bg-white
                        focus-within:ring-2 focus-within:ring-[#003b50]">

                <span class="pl-4 text-sm font-medium">
                    EURO
                </span>

                <input
                    type="number"
                    wire:model.live.debounce.300ms="amount"
                    aria-label="Donation amount"
                    placeholder="Type amount"
                    min="1"
                    step="0.01"
                    class="w-full min-w-0 bg-transparent
                           p-4 outline-none"
                >

            </div>

            <!-- Payment methods -->

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                @foreach ([
                    'ideal' => 'iDEAL',
                    'paypal' => 'PayPal',
                    'maestro' => 'Maestro'
                ] as $method => $label)

                    <button
                        type="button"
                        wire:click="selectPaymentMethod('{{ $method }}')"
                        aria-pressed="{{ $paymentMethod === $method ? 'true' : 'false' }}"
                        class="flex h-20 min-w-0 cursor-pointer
                               items-center justify-center
                               rounded border p-2 transition-colors
                               {{ $paymentMethod === $method
                                   ? 'border-[#003b50] bg-cyan-100 ring-1 ring-[#003b50]'
                                   : 'border-[#718b95] bg-white' }}"
                    >
                        <img
                            src="{{ asset('images/payments/' . $method . '.png') }}"
                            alt="{{ $label }}"
                            class="h-12 w-full object-contain"
                        >
                    </button>

                @endforeach

                <button
                    type="button"
                    disabled
                    class="flex h-20 items-center justify-center
                           rounded border border-[#718b95]
                           bg-white p-2 text-sm opacity-60"
                >
                    +3 more
                </button>

            </div>

            <!-- Donate button -->

            <button
                type="button"
                class="w-full cursor-pointer rounded-xl
                       bg-[#00c1d5] py-5 text-xl font-bold
                       text-white transition-colors
                       hover:bg-[#00aabb]"
            >
                Donate now
            </button>

        </div>

    </section>

</div>