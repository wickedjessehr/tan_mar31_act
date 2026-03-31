<template>
  <Head title="Edit Supplier" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Supplier</h2>
    </template>

    <div class="py-12">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form @submit.prevent="submit" class="bg-white shadow-sm sm:rounded-lg p-8 space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <TextInput v-model="form.name" class="w-full" />
            <InputError :errors="form.errors.name" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Person</label>
            <TextInput v-model="form.contact_person" class="w-full" />
            <InputError :errors="form.errors.contact_person" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
            <TextInput v-model="form.phone" class="w-full" />
            <InputError :errors="form.errors.phone" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
            <TextInput v-model="form.address" class="w-full" />
            <InputError :errors="form.errors.address" />
          </div>

          <div class="flex gap-4">
            <PrimaryButton :disabled="form.processing">Update</PrimaryButton>
            <Link :href="route('suppliers.index')" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</Link>
          </div>
        </form>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
  supplier: Object,
});

const form = useForm({
  name: props.supplier.name,
  contact_person: props.supplier.contact_person,
  phone: props.supplier.phone,
  address: props.supplier.address,
});

const submit = () => {
  form.put(route('suppliers.update', props.supplier.id));
};
</script>

