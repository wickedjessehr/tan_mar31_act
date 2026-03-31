<template>
  <Head title="Suppliers" />
  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Suppliers</h2>
        <Link :href="route('suppliers.create')" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
          New Supplier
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
                    <th>Contact</th>
                    <th>Phone</th>
                    <th>Products Count</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="supplier in suppliers.data" :key="supplier.id" class="even:bg-gray-50">
                    <td>{{ supplier.name }}</td>
                    <td>{{ supplier.contact_person }}</td>
                    <td>{{ supplier.phone }}</td>
                    <td>{{ supplier.products_count }}</td>
                    <td>
                      <Link :href="route('suppliers.show', supplier.id)" class="text-blue-500 mr-2">View</Link>
                      <Link :href="route('suppliers.edit', supplier.id)" class="text-green-500 mr-2">Edit</Link>
                      <button @click="destroy(supplier)" class="text-red-500">Delete</button>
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
  suppliers: Object,
});

const destroy = (supplier) => {
  if (confirm('Are you sure?')) {
    router.delete(route('suppliers.destroy', supplier.id));
  }
};
</script>

