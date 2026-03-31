<template>
  <Head title="Product Details" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ product.name }}</h2>
    </template>

    <div class="py-12">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-8">
          <div class="space-y-4">
            <div><strong>Supplier:</strong> {{ product.supplier.name }}</div>
            <div><strong>Price:</strong> ${{ product.price }}</div>
            <div><strong>SKU:</strong> {{ product.sku }}</div>
            <div v-if="product.inventory">
              <strong>Stock:</strong> {{ product.inventory.quantity }} @ {{ product.inventory.location }}
            </div>
            <div class="flex gap-4 mt-6">
              <Link :href="route('products.edit', product.id)" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Edit</Link>
              <Link :href="route('products.index')" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Back</Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  product: Object,
});
</script>

