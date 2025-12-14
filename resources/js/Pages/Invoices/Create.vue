<template>

    <Head title="clients" />
    <AuthenticatedLayout>
        <template #default>
            <div class="container mx-auto w-full px-2 ">
                <form @submit="submit">
                    <div class="space-y-12">

                        <div class="border-b border-white/10 pb-12 mt-10">
                            <h2 class="text-base/7 font-semibold text-white">Personal Information</h2>
                            <p class="mt-1 text-sm/6 text-gray-400">Use a permanent address where you can receive mail.
                            </p>

                            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                                <div class="sm:col-span-2">
                                    <label for="first-name" class="block text-sm/6 font-medium text-white">Fecha de
                                        Emision
                                    </label>
                                    <div class="mt-2">
                                        <input type="date" v-model="form.emission_date"
                                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="last-name" class="block text-sm/6 font-medium text-white">Fecha de
                                        Vencimiento
                                    </label>
                                    <div class="mt-2">
                                        <input type="date" v-model="form.due_date"
                                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                                    </div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="last-name"
                                        class="block text-sm/6 font-medium text-white">Cliente</label>
                                    <div class="mt-2">
                                        <select v-model="form.client_id"
                                            class="block w-full rounded-md bg-white/5  py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">
                                            <option v-for="client in clients" :key="client.id" :value="client.id">{{
                                                client.first_name + '' + client.last_name }}</option>
                                        </select>
                                    </div>
                                </div>



                            </div>
                        </div>

                        <div
                            class="relative flex flex-col w-full h-full  text-white bg-gray-800 shadow-md rounded-xl bg-clip-border">
                            <table class="w-full text-left table-auto min-w-max">
                                <thead>
                                    <tr>
                                        <th class="p-4 border-b border-blue-gray-100 bg-blue-gray-50">
                                            <p
                                                class="block font-sans text-sm antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                                Cantidad
                                            </p>
                                        </th>
                                        <th class="p-4 border-b border-blue-gray-100 bg-blue-gray-50">
                                            <p
                                                class="block font-sans text-sm antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                                Descripcion
                                            </p>
                                        </th>
                                        <th class="p-4 border-b border-blue-gray-100 bg-blue-gray-50">
                                            <p
                                                class="block font-sans text-sm antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                                Precio Unitario
                                            </p>
                                        </th>
                                        <th class="p-4 border-b border-blue-gray-100 bg-blue-gray-50">
                                            <p
                                                class="block font-sans text-sm antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                                Monto </p>
                                        </th>
                                        <th class="p-4 border-b border-blue-gray-100 bg-blue-gray-50">
                                            <button type="button" @click="AddProduct()"
                                                class="flex justify-center rounded-lg bg-purple-500 px-3 py-2 text-md font-semibold text-white shadow-sm hover:bg-purple-600 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                                <span class="hidden sm:inline">+</span>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(detail, index) in details">
                                        <td class="p-4">
                                            <input v-model="details[index].quantity" @input="calcTotal(index)"
                                                type="number"
                                                class="block font-sans text-sm antialiased font-normal rounded leading-normal text-gray-900">
                                            </input>
                                        </td>
                                        <td class="p-4">
                                            <input v-model="details[index].description"
                                                class="block font-sans text-sm antialiased font-normal rounded leading-normal text-gray-900">
                                            </input>
                                        </td>
                                        <td class="p-4">
                                            <input v-model="details[index].price" @input="calcTotal(index)"
                                                type="number"
                                                class="block font-sans text-sm antialiased font-normal rounded leading-normal text-gray-900">
                                            </input>
                                        </td>
                                        <td class="p-4">
                                            <input v-model="details[index].amount" :disabled="true" type="number"
                                                class="block font-sans text-sm antialiased font-medium rounded leading-normal text-gray-900">
                                            </input>
                                        </td>
                                        <td class="p-4">
                                            <button type="button" @click="DeleteProduct(detail)"
                                                class="flex justify-center rounded-lg bg-red-500 px-3 py-2 text-md font-semibold text-white shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                                                <span class="hidden sm:inline">X</span>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <td>SubTotal: {{ form.subtotal }}</td>
                                    <td>Itbis: {{ form.tax_amount }}</td>
                                    <td>Total: {{ form.total }}</td>
                                </tfoot>
                            </table>
                        </div>

                    </div>

                    <div class="mt-6 flex items-center justify-end gap-x-6">
                        <Link type="button" :href="route('clients.index')" class="text-sm/6 font-semibold text-white">
                        Cancel</Link>
                        <button type="submit"
                            class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
                    </div>
                </form>
            </div>
        </template>
    </AuthenticatedLayout>
</template>

<script>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

export default {
    components: {
        AuthenticatedLayout,
        Head,
        Link
    },
    props: {
        clients: Object
    },
    data() {
        return {
            form: useForm({
                emission_date: '',
                due_date: '',
                client_id: '',
                subtotal: '',
                tax_amount: '',
                total: '',
            }),
            details: []
        }
    },
    methods: {
        submit() {
            this.form.post(route('invoices.store', { details: this.details }));
        },
        AddProduct() {
            this.details.push({
                quantity: 1,
                description: '',
                price: 0,
                amount: 0,
            });
        },
        DeleteProduct(product) {
            this.details.splice(this.details.indexOf(product), 1);
        },
        calcTotal(index) {
            this.details[index].amount = this.details[index].quantity * this.details[index].price;
            this.form.subtotal = this.details.reduce((sum, detail) => {
                const total = parseFloat(detail.amount) || 0;
                return sum + total;
            }, 0);
            this.form.tax_amount = this.form.subtotal * 0.18;
            this.form.total = this.form.subtotal + this.form.tax_amount;

        },



    },

}
</script>
