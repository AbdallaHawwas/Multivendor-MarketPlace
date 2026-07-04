<div>
    <x-wizard-steps :steps="$steps" :current="$step" />

    @if ($step === 1)
        <div class="space-y-3">
            <label class="block text-sm font-medium">Category</label>
            <select wire:model.live="categoryId" class="w-full max-w-md rounded-lg border-slate-300">
                <option value="">Select category</option>
                @foreach ($categories as $root)
                    <optgroup label="{{ $root->nameEn }}">
                        <option value="{{ $root->id }}">{{ $root->nameEn }}</option>
                        @foreach ($root->children as $child)
                            <option value="{{ $child->id }}">— {{ $child->nameEn }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @error('categoryId') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    @endif

    @if ($step === 2 && $selectedCategory)
        <div class="max-w-lg space-y-4">
            @forelse ($selectedCategory->attributes as $attr)
                <div>
                    <label class="block text-sm font-medium">{{ $attr->name_en }}</label>
                    @if ($attr->type === 'select' && $attr->options)
                        <select wire:model="attributeValues.{{ $attr->id }}" class="mt-1 w-full rounded-lg border-slate-300">
                            <option value="">—</option>
                            @foreach ($attr->options as $option)
                                @php
                                    $value = is_array($option) ? ($option['slug'] ?? $option['name_en'] ?? '') : $option;
                                    $label = is_array($option) ? ($option['name_en'] ?? $value) : $option;
                                @endphp
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" wire:model="attributeValues.{{ $attr->id }}" class="mt-1 w-full rounded-lg border-slate-300">
                    @endif
                </div>
            @empty
                <p class="text-slate-500">No extra attributes for this category.</p>
            @endforelse
        </div>
    @endif

    @if ($step === 3)
        <div>
            <input type="file" wire:model="newImages" multiple accept="image/*" class="text-sm">
            <div wire:loading wire:target="newImages" class="text-sm text-slate-500">Uploading…</div>
            @error('imagePaths') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            <div class="mt-4 grid grid-cols-4 gap-3">
                @foreach ($imagePaths as $index => $path)
                    <div class="relative">
                        <img src="{{ asset('storage/'.$path) }}" class="aspect-square rounded-lg object-cover">
                        <button type="button" wire:click="removeImage({{ $index }})" class="absolute right-1 top-1 rounded bg-red-600 px-1 text-xs text-white">×</button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($step === 4)
        <div class="max-w-lg space-y-4">
            <div>
                <label class="block text-sm font-medium">City</label>
                <select wire:model.live="cityId" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="">Select city</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}">{{ $city->name_en }}</option>
                    @endforeach
                </select>
            </div>
            @if ($districts->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium">District</label>
                    <select wire:model="districtId" class="mt-1 w-full rounded-lg border-slate-300">
                        <option value="">—</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->id }}">{{ $district->name_en }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div>
                <label class="block text-sm font-medium">Title</label>
                <input type="text" wire:model="title" class="mt-1 w-full rounded-lg border-slate-300">
                @error('title') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Description</label>
                <textarea wire:model="description" rows="5" class="mt-1 w-full rounded-lg border-slate-300"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Price</label>
                    <input type="number" wire:model="price" min="0" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Condition</label>
                    <select wire:model="condition" class="mt-1 w-full rounded-lg border-slate-300">
                        <option value="new">New</option>
                        <option value="used">Used</option>
                    </select>
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model="isNegotiable"> Price negotiable
            </label>
        </div>
    @endif

    @if ($step === 5)
        <dl class="max-w-lg space-y-2 rounded-xl border border-slate-200 bg-white p-6 text-sm">
            <div><dt class="font-medium text-slate-500">Category</dt><dd>{{ $selectedCategory?->name_en }}</dd></div>
            <div><dt class="font-medium text-slate-500">Title</dt><dd>{{ $title }}</dd></div>
            <div><dt class="font-medium text-slate-500">Price</dt><dd>{{ $price }}</dd></div>
            <div><dt class="font-medium text-slate-500">Images</dt><dd>{{ count($imagePaths) }} uploaded</dd></div>
        </dl>
    @endif

    <div class="mt-8 flex gap-3">
        @if ($step > 1)
            <x-button variant="secondary" type="button" wire:click="previousStep">Back</x-button>
        @endif
        @if ($step < 5)
            <x-button type="button" wire:click="nextStep">Continue</x-button>
        @else
            <x-button type="button" wire:click="submit">Submit ad</x-button>
        @endif
    </div>
</div>
