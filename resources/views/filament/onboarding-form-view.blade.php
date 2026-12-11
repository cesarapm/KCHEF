<div class="space-y-6">
    <div class="grid grid-cols-2 gap-4">
        @if ($form->primary_clients)
            <div class="col-span-1">
                <label class="block text-sm font-semibold text-gray-700">Primary Clients</label>
                <p class="text-sm text-gray-600 mt-1">{{ $form->primary_clients }}</p>
            </div>
        @endif

        @if ($form->start_date)
            <div class="col-span-1">
                <label class="block text-sm font-semibold text-gray-700">Start Date</label>
                <p class="text-sm text-gray-600 mt-1">{{ $form->start_date->format('d/m/Y') }}</p>
            </div>
        @endif

        @if ($form->household_address)
            <div class="col-span-2">
                <label class="block text-sm font-semibold text-gray-700">Address</label>
                <p class="text-sm text-gray-600 mt-1">{{ $form->household_address }}</p>
            </div>
        @endif

        @if ($form->number_of_adults)
            <div class="col-span-1">
                <label class="block text-sm font-semibold text-gray-700">Number of Adults</label>
                <p class="text-sm text-gray-600 mt-1">{{ $form->number_of_adults }}</p>
            </div>
        @endif

        @if ($form->number_of_kids)
            <div class="col-span-1">
                <label class="block text-sm font-semibold text-gray-700">Number of Kids</label>
                <p class="text-sm text-gray-600 mt-1">{{ $form->number_of_kids }}</p>
            </div>
        @endif

        @if ($form->kids_ages)
            <div class="col-span-2">
                <label class="block text-sm font-semibold text-gray-700">Kids Ages</label>
                <p class="text-sm text-gray-600 mt-1">
                    @if (is_array($form->kids_ages))
                        {{ implode(', ', $form->kids_ages) }}
                    @else
                        {{ $form->kids_ages }}
                    @endif
                </p>
            </div>
        @endif
    </div>

    <hr class="my-4">

    <div class="space-y-4">
        @if ($form->household_goals && is_array($form->household_goals) && count($form->household_goals) > 0)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Household Goals</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($form->household_goals as $goal)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            {{ is_string($goal) ? $goal : json_encode($goal) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($form->dietary_preferences && is_array($form->dietary_preferences) && count($form->dietary_preferences) > 0)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Dietary Preferences</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($form->dietary_preferences as $pref)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            {{ is_string($pref) ? $pref : json_encode($pref) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($form->nutrition_preferences && is_array($form->nutrition_preferences) && count($form->nutrition_preferences) > 0)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nutrition Preferences</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($form->nutrition_preferences as $pref)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                            {{ is_string($pref) ? $pref : json_encode($pref) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($form->favorite_cuisines && is_array($form->favorite_cuisines) && count($form->favorite_cuisines) > 0)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Favorite Cuisines</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($form->favorite_cuisines as $cuisine)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                            {{ is_string($cuisine) ? $cuisine : json_encode($cuisine) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($form->favorite_restaurants && is_array($form->favorite_restaurants) && count($form->favorite_restaurants) > 0)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Favorite Restaurants</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($form->favorite_restaurants as $restaurant)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            {{ is_string($restaurant) ? $restaurant : json_encode($restaurant) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($form->foods_to_avoid)
            <div>
                <label class="block text-sm font-semibold text-gray-700">Foods to Avoid</label>
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 mt-2">
                    <p class="text-sm text-red-700">
                        @if (is_array($form->foods_to_avoid))
                            {{ implode(', ', $form->foods_to_avoid) }}
                        @else
                            {{ $form->foods_to_avoid }}
                        @endif
                    </p>
                </div>
            </div>
        @endif

        @if ($form->children_preferences)
            <div>
                <label class="block text-sm font-semibold text-gray-700">Children Preferences</label>
                <div class="bg-pink-50 border border-pink-200 rounded-lg p-3 mt-2">
                    <p class="text-sm text-pink-700">
                        @if (is_array($form->children_preferences))
                            {{ implode(', ', $form->children_preferences) }}
                        @else
                            {{ $form->children_preferences }}
                        @endif
                    </p>
                </div>
            </div>
        @endif
    </div>

    <hr class="my-4">

    <div class="flex items-center justify-between pt-2">
        <div>
            <label class="block text-sm font-semibold text-gray-700">Status</label>
            <div class="mt-2">
                @if ($form->status === 'completed')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        ✅ Completed
                    </span>
                @elseif ($form->status === 'pending')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        ⏳ Pending
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                        {{ ucfirst($form->status ?? '') }}
                    </span>
                @endif
            </div>
        </div>
        @if ($form->completed_at)
            <div>
                <label class="block text-sm font-semibold text-gray-700">Completed At</label>
                <p class="text-sm text-gray-600 mt-1">{{ $form->completed_at->format('d/m/Y H:i') }}</p>
            </div>
        @endif
    </div>
</div>

