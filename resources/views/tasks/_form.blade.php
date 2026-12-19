
<div class="mb-3">
    <label for="title" class="form-label">Task Title</label>
    <input
        type="text"
        name="title"
        id="title"
        class="form-control"
        value="{{ old('title', $task->title ?? '') }}"
        required
    >
    @error('title')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea
        name="description"
        id="description"
        class="form-control"
        rows="4"
    >{{ old('description', $task->description ?? '') }}</textarea>
    @error('description')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status" class="form-select" required>
        @foreach(['pending', 'in_progress', 'completed'] as $status)
            <option value="{{ $status }}"
                @selected(old('status', $task->status ?? 'pending') === $status)>
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="priority" class="form-label">Priority</label>
    <select name="priority" id="priority" class="form-select" required>
        @foreach(['low', 'medium', 'high'] as $priority)
            <option value="{{ $priority }}"
                @selected(old('priority', $task->priority ?? 'medium') === $priority)>
                {{ ucfirst($priority) }}
            </option>
        @endforeach
    </select>
    @error('priority')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="due_date" class="form-label">Due Date</label>
    <input
        type="date"
        name="due_date"
        id="due_date"
        class="form-control"
        value="{{ old('due_date', isset($task) && $task->due_date ? \Illuminate\Support\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}"
    >
    @error('due_date')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('tasks.index') }}" class="btn btn-secondary">
    Cancel
</a>
