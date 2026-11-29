<x-layout title="edit IDEA #{{ $idea->id }}">
    <a href="/Ideas"
        class="inline-flex items-center gap-x-1 text-sm/6 font-medium text-gray-400 transition hover:text-white">
        <span aria-hidden="true">&larr;</span> Back to ideas
    </a>

    <form action="/Ideas/{{ $idea->id }}" method="post">

        @csrf
        @method('PATCH')
        <div class="col-span-full">
            <label for="idea" class="block text-sm/6 font-medium text-white">Update your idea</label>

            <div class="mt-2">
                <textarea id="idea" name="idea" rows="3"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">{{ $idea->description }}</textarea>
            </div>

            <p class="mt-3 text-sm/6 text-gray-400">Write a few sentences about yourself.</p>
            <x-forms.error name="idea" />
        </div>
        <button type="submit"
            class="rounded-full bg-yellow-500 px-6 py-2.5 text-sm font-semibold text-black shadow-lg shadow-yellow-600/30 transition duration-200 hover:not-focus:bg-yellow-600 hover:shadow-yellow-600/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-500 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50">
            update
        </button>
    </form>
</x-layout>