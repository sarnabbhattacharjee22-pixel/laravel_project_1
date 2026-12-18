<div class="category-manager__node">
    <input
        type="radio"
        name="category_selection"
        id="category-choice-{{ $node['id'] }}"
        value="{{ $node['id'] }}"
        class="category-manager__radio visually-hidden"
        data-delete-url="{{ route('category.destroy', $node['id']) }}"
    >
    <label class="category-manager__choice" for="category-choice-{{ $node['id'] }}">
        <i
            class="bx {{ count($node['children']) > 0 ? 'bx-folder text-primary fs-4' : 'bx-file text-muted fs-5' }}"
            aria-hidden="true"
        ></i>
        <span class="flex-grow-1">
            <span class="d-block fw-semibold text-dark text-truncate">{{ $node['name'] }}</span>
            @if (count($node['children']) > 0)
                <span class="small text-muted">
                    {{ count($node['children']) }} {{ \Illuminate\Support\Str::plural('subcategory', count($node['children'])) }}
                </span>
            @endif
        </span>
        <i class="bx bx-radio-circle text-muted fs-4" aria-hidden="true"></i>
    </label>

    @if (count($node['children']) > 0)
        <div class="category-manager__children">
            @foreach ($node['children'] as $child)
                @include('backend.category.partials.category-tree-node', ['node' => $child])
            @endforeach
        </div>
    @endif
</div>
