<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl">
        Companies
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">
        Welcome {{ auth()->user()->name }}
    </flux:subheading>
    <flux:separator/>
</div>
<div class="flex flex-col">
    <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
            <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                ID
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Company
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Number of Employees
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200">
                        @foreach ($companies as $company)
                        <tr class="text-center bg-nos-100 hover:bg-nos-50 dark:bg-nos-900 dark:hover:bg-nos-700">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                {{ $company->id }}
                            </td>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-zinc-900 dark:text-white flex justify-left items-center">
                                <img src="{{ $company->logo_url }}" alt="" class="w-10 h-10 rounded-full m-4">
                                <span>{{ $company->name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                {{ $company->departments->flatMap->designations->flatMap->employees->count() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                <div class="flex space-x-2">
                                    <flux:button 
                                        variants="filled" 
                                        icon="pencil" 
                                        :href="route('companies.edit', $company->id)"
                                    />
                                
                                    <flux:button 
                                        variants="danger" 
                                        icon="trash" 
                                        wire:click="delete({{ $company->id }})"
                                    />
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
