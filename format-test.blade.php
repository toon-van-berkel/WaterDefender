<input
    id="firstName"
    name="firstName"
    type="text"
    @error('firstName')
        aria-describedby="firstName-error"
    @enderror
    class="w-full rounded border"
/>

<button
    class="cursor-pointer {{ $amount == $option ? 'bg-white' : 'bg-black' }}"
>
    Donate
</button>