<script>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

export default {
    props: {
        invoices: Object
    },
    components: {
        AuthenticatedLayout,
        Head,
        Link
    }
}
</script>

<template>

    <Head title="Invoices" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Facturas
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="flex justify-end">
                    <Link :href="route('invoices.create')" as="button"
                        class="flex justify-center gap-2 rounded-lg bg-purple-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-600 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <span class="hidden sm:inline">Nueva Factura</span>
                    </Link>
                </div>
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <table class="table-auto">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Cliente</th>
                                    <th>Fecha de emision</th>
                                    <th>Fecha de Vencimiento</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="invoice in invoices">
                                    <th>{{ invoice.id }}</th>
                                    <td>{{ invoice.client.first_name }} {{ invoice.client.last_name }}</td>
                                    <td>{{ invoice.emission_date }}</td>
                                    <td>{{ invoice.due_date }}</td>
                                    <td>{{ invoice.active == true ? 'activo' : 'inactivo' }}</td>
                                    <td>
                                        <Link :href="route('invoices.show',invoice)">Abrir</Link>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
