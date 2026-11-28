<div class="form-row">
    <label class="label" for="title">Timeline title</label>
    <input class="field" id="title" name="title" value="{{ old('title', $timeline->title ?? '') }}" maxlength="120" required>
    @error('title')<p class="error">{{ $message }}</p>@enderror
</div>
<div class="form-row">
    <label class="label" for="description">A little context <span class="font-normal text-[#898b82]">(optional)</span></label>
    <textarea class="field min-h-24 resize-y" id="description" name="description" maxlength="2000" rows="3">{{ old('description', $timeline->description ?? '') }}</textarea>
    @error('description')<p class="error">{{ $message }}</p>@enderror
</div>
<div class="form-row">
    <label class="label" for="type">What kind of timeline?</label>
    <select class="field" id="type" name="type" required>
        @foreach (['personal' => 'Personal', 'project' => 'Project', 'historical' => 'Historical', 'custom' => 'Custom'] as $value => $label)
            <option value="{{ $value }}" @selected(old('type', $timeline->type ?? 'personal') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('type')<p class="error">{{ $message }}</p>@enderror
</div>
<div class="form-row">
    <label class="label" for="visibility">Who can see it?</label>
    <select class="field" id="visibility" name="visibility" required>
        @foreach (['private' => 'Private — just for you', 'public' => 'Public — anyone with the link'] as $value => $label)
            <option value="{{ $value }}" @selected(old('visibility', $timeline->visibility ?? 'private') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('visibility')<p class="error">{{ $message }}</p>@enderror
</div>
