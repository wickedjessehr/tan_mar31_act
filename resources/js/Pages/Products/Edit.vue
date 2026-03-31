<template>
  <Head title="Edit Product" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
    </template>

    <div class="py-12">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form @submit.prevent="submit" class="bg-white shadow-sm sm:rounded-lg p-8 space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Supplier</label>
            <select v-model="form.supplier_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
              <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.name }}</option>
            </select>
            <InputError :errors="form.errors.supplier_id" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <TextInput v-model="form.name" class="w-full" />
            <InputError :errors="form.errors.name" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Price</label>
            <TextInput v-model="form.price" type="number" step="0.01" class="w-full" />
            <InputError :errors="form.errors.price" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
            <TextInput v-model="form.sku" class="w-full" />
            <InputError :errors="form.errors.sku" />
          </div>

          <div class="flex gap-4">
            <PrimaryButton :disabled="form.processing">Update</PrimaryButton>
            <Link :href="route('products.index')" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</Link>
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
  product: Object,
  suppliers: Array,
});

const form = useForm({
  supplier_id: props.product.supplier_id,
  name: props.product.name,
  price: props.product.price,
  sku: props.product.sku,
});

const submit = () => {
  form.put(route('products.update', props.product.id));
};
</script>

