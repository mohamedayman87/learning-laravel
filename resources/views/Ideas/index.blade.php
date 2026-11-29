<x-layout title="Home" class="">

   <div class="mt-8">
      <div class="flex items-center justify-between">
         <h2 class="text-base/7 font-semibold text-white">Your ideas</h2>
         <span
            class="rounded-full bg-yellow-400/10 px-2.5 py-0.5 text-xs font-medium text-yellow-400 ring-1 ring-inset ring-yellow-500/20">
            {{ $ideas->count() }}
         </span>
      </div>

      <ul role="list" class="mt-4 space-y-3">
         @forelse($ideas as $idea)
            @if ($idea->description == '')
               @continue
            @endif
             <x-card :idea="$idea" />
         @empty
            <li class="rounded-lg border border-dashed border-white/15 px-4 py-10 text-center">
               <p class="text-sm/6 font-semibold text-white">No ideas yet</p>
               <p class="mt-1 text-sm/6 text-gray-400">Add your first idea and it will show up here.</p>
            </li>
         @endforelse
      </ul>
   </div>
</x-layout>