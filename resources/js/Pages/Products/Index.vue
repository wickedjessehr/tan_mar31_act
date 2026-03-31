<template>
  <Head title="Products" />
  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
        <Link :href="route('products.create')" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
          New Product
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y-2 divide-gray-200">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Supplier</th>
                    <th>Price</th>
                    <th>SKU</th>
                    <th>Stock</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="product in products.data" :key="product.id" class="even:bg-gray-50">
                    <td>{{ product.name }}</td>
                    <td>{{ product.supplier?.name }}</td>
                    <td>${{ product.price }}</td>
                    <td>{{ product.sku }}</td>
                    <td>{{ product.inventory?.quantity || 0 }}</td>
                    <td>
                      <Link :href="route('products.show', product.id)" class="text-blue-500 mr-2">View</Link>
                      <Link :href="route('products.edit', product.id)" class="text-green-500 mr-2">Edit</Link>
                      <button @click="destroy(product)" class="text-red-500">Delete</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- Pagination handled by Inertia -->
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

defineProps({
  products: Object,
});

const destroy = (product) => {
  if (confirm('Are you sure?')) {
    router.delete(route('products.destroy', product.id));
  }
};
</script>

