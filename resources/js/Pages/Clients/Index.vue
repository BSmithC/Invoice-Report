<template>

    <Head title="clients" />
    <AuthenticatedLayout>


        <template #default>
            <div
                class="flex items-center justify-center rounded-lg bg-white-500 py-12 dark:bg-gray-900 dark:text-white">
                <div class="container mx-auto w-full px-2">

                    <div class="flex justify-end">
                        <Link :href="route('clients.create')" as="button"
                            class="flex justify-center gap-2 rounded-lg bg-purple-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-600 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <span class="hidden sm:inline">Nuevo Cliente</span>
                        </Link>
                    </div>
                    <!-- Table (Desktop) -->
                    <div
                        class="hidden lg:block relative overflow-x-auto border border-gray-200 dark:border-gray-700/60 rounded-lg my-4 mx-4 lg:mx-10">
                        <div class="min-w-full overflow-x-auto">
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                <thead
                                    class="text-xs uppercase bg-purple-500 text-white dark:bg-gray-800 dark:text-gray-200">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 cursor-pointer whitespace-nowrap">
                                            #
                                        </th>
                                        <th scope="col" class="px-6 py-3 cursor-pointer">
                                            Nombre
                                        </th>


                                        <th scope="col" class="cursor-pointer">
                                            Fecha de Creación
                                        </th>

                                        <th class="cursor-pointer text-nowrap p-4">
                                            <div class="flex items-center justify-between" @click="toggleShowDeleted()">
                                                <div class="flex items-center gap-1">
                                                    <h2>Estado</h2>
                                                </div>
                                            </div>
                                        </th>
                                        <th scope="col" class="p-4">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="client in clients" :key="client.id">
                                        <td class="p-4">{{ client.id }}</td>
                                        <td class="p-4">{{ client.first_name }} {{ client.last_name }}</td>
                                        <td class="p-4">{{ formatDate(client.created_at) }}</td>

                                        <td class="p-4">
                                            <div class="flex items-center gap-2">
                                                <span :class="statusIndicatorClasses(client.status)" />
                                                <p :class="statusBadgeClasses(client.status)">
                                                    <HandThumbDown v-if="client.status == 0" />
                                                    <HandThumbUp v-else />
                                                </p>
                                            </div>
                                        </td>
                                        <td class="p-4">
                                            <Link :href="route('clients.show', client.id)" class="text-purple-500">
                                            Abrir
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div v-if="!clients.length"
                                class="text-center text-gray-500 dark:text-gray-400 py-4 w-full">
                                No hay registros disponibles.
                            </div>
                        </div>

                    </div>



                </div>
            </div>
        </template>





    </AuthenticatedLayout>

</template>


<script>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';



export default {


    props: {
        clients: Object,
    },
    components: {
        AuthenticatedLayout,
        Head,

        Link,


    },

    methods: {
        formatDate(date) {
            const d = new Date(date);
            return d.toISOString().split('T')[0];
        },
        statusBadgeClasses(status) {
            return {
                true: "bg-green-200 text-green-700 px-2 py-1 rounded",
                false: "bg-red-200 text-red-700 px-2 py-1 rounded",
            }[status] || "bg-gray-200 text-gray-700 px-2 py-1 rounded";
        },

        statusIndicatorClasses(status) {
            return {
                Up: "bg-green-600 size-2 rounded-full animate-pulse",
                Down: "bg-red-600 size-2 rounded-full animate-ping",
            }[status] || "bg-gray-600 size-2 rounded-full";
        },



    }
};

</script>
