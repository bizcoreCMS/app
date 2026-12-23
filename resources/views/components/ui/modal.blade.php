@props (['id', 'title'])

<dialog
    id="{{ $id }}"
    class="ui-modal"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes }}
>
    <div class="ui-modal__content">
        <div class="mb-5 flex items-start justify-between gap-4">
            <h2 class="text-xl font-bold" id="{{ $id }}-title">{{ $title }}</h2>
            <button
                class="ui-button ui-button--secondary ui-button--sm"
                type="button"
                data-modal-close
            >
                Close
            </button>
        </div>
        {{ $slot }}
    </div>
</dialog>
