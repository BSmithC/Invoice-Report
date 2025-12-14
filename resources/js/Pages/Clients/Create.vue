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
                                <div class="sm:col-span-3">
                                    <label for="first-name" class="block text-sm/6 font-medium text-white">First
                                        name</label>
                                    <div class="mt-2">
                                        <input type="text" v-model="form.first_name"  id="first-name" autocomplete="given-name"
                                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                                    </div>
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="last-name" class="block text-sm/6 font-medium text-white">Last
                                        name</label>
                                    <div class="mt-2">
                                        <input type="text" v-model="form.last_name" id="last-name" autocomplete="family-name"
                                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                                    </div>
                                </div>
                                  <div class="sm:col-span-3">
                                    <label for="last-name" class="block text-sm/6 font-medium text-white">DNI</label>
                                    <div class="mt-2">
                                        <input type="text" v-model="form.DNI"  id="last-name" autocomplete="family-name"
                                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                                    </div>
                                </div>


                                <div class="col-span-full">
                                    <label for="street-address" class="block text-sm/6 font-medium text-white">Street
                                        address</label>
                                    <div class="mt-2">
                                        <input type="text"  v-model="form.address"  id="street-address"
                                            autocomplete="street-address"
                                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="mt-6 flex items-center justify-end gap-x-6">
                        <Link type="button" :href="route('clients.index')" class="text-sm/6 font-semibold text-white">Cancel</Link>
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
    props:{

    },
    data(){
        return {
            form:useForm({
                first_name: '',
                last_name: '',
                DNI: '',
                address: '',
            })
        }
    },
    methods:{
        submit(){
          this.form.post(route('clients.store'));
        }
    },

}
</script>
