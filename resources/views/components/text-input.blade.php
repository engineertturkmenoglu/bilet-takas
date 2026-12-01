@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100 dark:placeholder-slate-400 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm transition duration-200']) }}>
