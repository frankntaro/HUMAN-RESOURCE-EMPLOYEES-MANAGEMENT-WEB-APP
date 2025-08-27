<div>
    <div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl">
        Companies
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">
        Create a New company.
    </flux:subheading>
    <flux:separator/>
</div>
<form wire:submit="save" class="my-6 w-full space-y-6">
    <!-- Company Name -->
    <flux:input 
        label="Company Name" 
        wire:model.live="company.name" 
        :invalid="$errors->has('company.name')"
        placeholder="Enter company name"
    />

    <!-- Company Email -->
    <flux:input 
        label="Company Email Address" 
        wire:model.live="company.email" 
        :invalid="$errors->has('company.email')"
        type="email"
        placeholder="company@example.com"
    />

    <!-- Company Website -->
    <flux:input 
        label="Company Website" 
        wire:model.live="company.website" 
        :invalid="$errors->has('company.website')"
        placeholder="https://example.com"
    />

    <!-- Company Logo Upload -->
    <flux:input 
        label="Company Logo" 
        wire:model="logo" 
        :invalid="$errors->has('logo')" 
        type="file"
        accept="image/*"
    />

    <!-- Submit Button -->
    <flux:button variant="primary" type="submit">
        Save
    </flux:button>
</form>
</div>
