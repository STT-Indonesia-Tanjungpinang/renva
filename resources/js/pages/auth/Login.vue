<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import TextLink from '@/components/TextLink.vue';

defineOptions({
    layout: {
        title: 'Masuk ke RENVA',
        description: 'Gunakan akun yang diberikan administrator institusi',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Masuk" />

    <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-2">
            <label for="email" class="text-sm font-medium">Email</label>
            <InputText id="email" name="email" type="email" class="w-full" required autofocus />
            <p v-if="errors.email" class="text-sm text-red-600">{{ errors.email }}</p>
        </div>
        <div class="grid gap-2">
            <div class="flex items-center justify-between">
                <label for="password" class="text-sm font-medium">Kata sandi</label>
                <TextLink v-if="canResetPassword" :href="request()">Lupa kata sandi?</TextLink>
            </div>
            <Password id="password" name="password" class="w-full" input-class="w-full" :feedback="false" toggle-mask required />
            <p v-if="errors.password" class="text-sm text-red-600">{{ errors.password }}</p>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <Checkbox name="remember" binary />
            Ingat saya
        </label>
        <Button type="submit" label="Masuk" :loading="processing" class="w-full" />
    </Form>
</template>
