@props([
    'name'=>'required'
])

      @error($name)
            <div role="alert"
               class="mt-3 flex items-start gap-x-2 rounded-md border border-red-500/20 bg-red-500/10 px-3 py-2 text-sm/6 text-red-400">
               <svg class="mt-0.5 size-4 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                  <path fill-rule="evenodd"
                     d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                     clip-rule="evenodd" />
               </svg>
               <span>{{ $message }}</span>
            </div>
         @enderror