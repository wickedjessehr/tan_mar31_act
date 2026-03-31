<template>
  <Head title="Edit Inventory" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Inventory</h2>
    </template>

    <div class="py-12">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form @submit.prevent="submit" class="bg-white shadow-sm sm:rounded-lg p-8 space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Product</label>
            <select v-model="form.product_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
              <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }} ({{ product.sku }})</option>
            </select>
            <InputError :errors="form.errors.product_id" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
            <TextInput v-model="form.quantity" type="number" class="w-full" />
            <InputError :errors="form.errors.quantity" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
            <TextInput v-model="form.location" class="w-full" />
            <InputError :errors="form.errors.location" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Reorder Level</label>
            <TextInput v-model="form.reorder_level" type="number" class="w-full" />
            <InputError :errors="form.errors.reorder_level" />
          </div>

          <div class="flex gap-4">
            <PrimaryButton :disabled="form.processing">Update</PrimaryButton>
            <Link :href="route('inventories.index')" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</Link>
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
  inventory: Object,
  products: Array,
});

const form = useForm({
  product_id: props.inventory.product_id,
  quantity: props.inventory.quantity,
  location: props.inventory.location,
  reorder_level: props.inventory.reorder_level,
});

const submit = () => {
  form.put(route('inventories.update', props.inventory.id));
};
</script>

