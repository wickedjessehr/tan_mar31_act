<template>
  <Head title="Inventories" />
  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventories</h2>
        <Link :href="route('inventories.create')" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
          New Inventory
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
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Location</th>
                    <th>Reorder Level</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="inventory in inventories.data" :key="inventory.id" class="even:bg-gray-50">
                    <td>{{ inventory.product.name }} ({{ inventory.product.sku }})</td>
                    <td>{{ inventory.quantity }}</td>
                    <td>{{ inventory.location }}</td>
                    <td>{{ inventory.reorder_level }}</td>
                    <td>
                      <Link :href="route('inventories.edit', inventory.id)" class="text-green-500 mr-2">Edit</Link>
                      <button @click="destroy(inventory)" class="text-red-500">Delete</button>
                    </td>
                  </tr>
                </tbody>
              </table>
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
import { router } from '@inertiajs/vue3';

defineProps({
  inventories: Object,
});

const destroy = (inventory) => {
  if (confirm('Are you sure?')) {
    router.delete(route('inventories.destroy', inventory.id));
  }
};
</script>

