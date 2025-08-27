<div>
    <div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl">
        Departments
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">List of departments for {{getCompany()->name}}</flux:subheading>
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
                                #
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                department Name
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Number of Designations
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
                        @foreach ($departments as $index => $department)
                        <tr class="text-center bg-nos-100 hover:bg-nos-50 dark:bg-nos-900 dark:hover:bg-nos-700">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                {{ $departments->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-900 dark:text-white flex justify-left items-center">
                                
                                <span>{{ $department->name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                {{ $department->designations->count() }}
                            </td>
                              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                {{ $department->designations->flatMap->employees->count() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                <div class="flex space-x-2">
                                    <flux:button 
                                        variants="filled" 
                                        icon="pencil" 
                                        :href="route('departments.edit', $department->id)"
                                    />
                                
                                    <flux:button 
                                        variants="danger" 
                                        icon="trash" 
                                        wire:click="delete({{ $department->id }})"
                                    />
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
               <!-- Pagination here -->
<div class="py-4 px-2 bg-nos-200 dark:bg-nos-950">
    {{ $departments->links() }}
</div>
            </div>
        </div>
    </div>
</div>

</div>
