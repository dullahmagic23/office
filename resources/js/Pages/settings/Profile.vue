<script setup lang="ts">
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { type BreadcrumbItem, type SharedData, type User } from '@/types';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Props {
    mustVerifyEmail: boolean;
    status?: string;
}

defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Profile settings',
        href: '/settings/profile',
    },
];

const page = usePage<SharedData>();
const user = page.props.auth.user as User;

const form = useForm({
    name: user.name,
    email: user.email,
});

const avatarForm = useForm({
    avatar: null as File | null,
});

const selectedAvatar = ref<string>(`/storage/${user.avatar}` || '/images/default-avatar.png');

const handleAvatarChange = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alert('Avatar size should not exceed 2MB');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            selectedAvatar.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);

        avatarForm.avatar = file;
    }
};

const updateUserAvatar = () => {
    console.log('Uploading:', avatarForm.avatar);
    avatarForm.post(route('profile.update-avatar'), {
        preserveScroll: true,
        forceFormData: true, // Important for file upload
    });
};

const submit = () => {
    form.patch(route('profile.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AuthenticatedLayout :breadcrumbs="breadcrumbs">
        <Head title="Profile settings" />
            <div class="flex flex-col space-y-6 p-6 bg-white dark:bg-gray-900 dark:text-gray-100 rounded shadow">
                <HeadingSmall title="Profile information" description="Update your name, email address, and avatar" />
                <form @submit.prevent="updateUserAvatar">
                    <!-- Avatar Section -->
                    <div class="flex items-center gap-6 border-4 rounded-full px-4 py-2 dark:border-gray-700">
                        <img :src="selectedAvatar" alt="User Avatar" class="h-20 w-20 rounded-full border-4 border-blue-200 object-cover shadow dark:border-blue-700" />
                        <div>
                            <Label for="avatar" class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Change Avatar</Label>
                            <input
                                id="avatar"
                                type="file"
                                accept="image/*"
                                @change="handleAvatarChange"
                                class="block w-full text-sm text-gray-500 transition file:mr-4 file:rounded-full file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100 dark:text-gray-300 dark:file:bg-blue-900 dark:file:text-blue-300 dark:hover:file:bg-blue-800"
                            />
                            <InputError class="mt-2" :message="avatarForm.errors.avatar" />
                        </div>
                        <Button type="submit" variant="default">
                            <span v-if="avatarForm.processing">Updating...</span>
                            <span v-else>Update Avatar</span>
                        </Button>
                    </div>
                </form>
                <form @submit.prevent="submit" class="space-y-6">
                    <div class="grid gap-2">
                        <Label for="name">Name</Label>
                        <Input id="name" class="mt-1 block w-full dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100" v-model="form.name" required autocomplete="name" placeholder="Full name" />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="email">Email address</Label>
                        <Input
                            id="email"
                            type="email"
                            class="mt-1 block w-full dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100"
                            v-model="form.email"
                            required
                            autocomplete="username"
                            placeholder="Email address"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div v-if="mustVerifyEmail && !user.email_verified_at">
                        <p class="-mt-4 text-sm text-muted-foreground dark:text-gray-400">
                            Your email address is unverified.
                            <Link
                                :href="route('verification.send')"
                                method="post"
                                as="button"
                                class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:!decoration-current dark:decoration-neutral-500"
                            >
                                Click here to resend the verification email.
                            </Link>
                        </p>

                        <div v-if="status === 'verification-link-sent'" class="mt-2 text-sm font-medium text-green-600 dark:text-green-400">
                            A new verification link has been sent to your email address.
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <Button :disabled="form.processing">Save</Button>

                        <Transition
                            enter-active-class="transition ease-in-out"
                            enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out"
                            leave-to-class="opacity-0"
                        >
                            <p v-show="form.recentlySuccessful" class="text-sm text-neutral-600 dark:text-gray-300">Saved.</p>
                        </Transition>
                    </div>
                </form>
            </div>
    </AuthenticatedLayout>
</template>
