@props(['question'])

<details class="faq-item">
    <summary class="faq-item__question">
        {{ $question }}

        <span class="faq-item__indicator" aria-hidden="true">+</span>
    </summary>

    <div class="faq-item__answer">{{ $slot }}</div>
</details>
