   <a {{ $attributes->merge(['class' => 'card bg-blue-100 text-neutral-content w-96']) }}>
       <div class="card-body items-center text-center">
           <h2 class="card-title"> {{ $slot }}</h2>
       </div>
   </a>
