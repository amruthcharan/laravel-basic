<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('API Key Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Glassmorphism Card -->
            <div class="bg-white/80 dark:bg-gray-800/50 backdrop-blur-lg overflow-hidden shadow-2xl sm:rounded-2xl border border-white/20 dark:border-white/10 transition-all duration-300 hover:shadow-indigo-500/10 hover:scale-[1.005]">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-500/10 border border-green-500/20 text-green-600 dark:text-green-400 rounded-lg animate-pulse">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Generate Key Form -->
                    <div class="mb-10">
                        <h3 class="text-lg font-medium mb-4">{{ __('Generate New API Key') }}</h3>
                        <form action="{{ route('api-keys.store') }}" method="POST" class="flex flex-col sm:flex-row gap-4">
                            @csrf
                            <div class="flex-grow">
                                <x-text-input id="name" name="name" type="text" class="w-full" placeholder="Key Name (e.g. Production)" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                            <x-primary-button class="justify-center whitespace-nowrap bg-indigo-600 hover:bg-indigo-700 transition-all transform hover:scale-105 active:scale-95">
                                {{ __('Generate Key') }}
                            </x-primary-button>
                        </form>
                    </div>

                    <!-- keys List -->
                    <div>
                        <h3 class="text-lg font-medium mb-4">{{ __('Your API Keys') }}</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <th class="py-3 px-4 font-semibold text-sm uppercase tracking-wider text-gray-500">{{ __('Name') }}</th>
                                        <th class="py-3 px-4 font-semibold text-sm uppercase tracking-wider text-gray-500">{{ __('Last Used') }}</th>
                                        <th class="py-3 px-4 font-semibold text-sm uppercase tracking-wider text-gray-500">{{ __('Created At') }}</th>
                                        <th class="py-3 px-4 font-semibold text-sm uppercase tracking-wider text-gray-500 text-right">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($apiKeys as $key)
                                        <tr class="border-b border-gray-100 dark:border-gray-800 transition-colors hover:bg-gray-50 dark:hover:bg-white/5">
                                            <td class="py-4 px-4 font-medium">{{ $key->name }}</td>
                                            <td class="py-4 px-4 text-sm text-gray-500">
                                                {{ $key->last_used_at ? $key->last_used_at->diffForHumans() : __('Never') }}
                                            </td>
                                            <td class="py-4 px-4 text-sm text-gray-500">
                                                {{ $key->created_at->format('M j, Y') }}
                                            </td>
                                            <td class="py-4 px-4 text-right">
                                                <form action="{{ route('api-keys.destroy', $key) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors text-sm font-semibold uppercase tracking-tight" onclick="return confirm('Are you sure?')">
                                                        {{ __('Revoke') }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-gray-500 italic">
                                                {{ __('No API keys found. Generate one to get started.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
