<template>
    <MusicLayout>
        <template #title>
            Mes clés API
        </template>

        <template #action>
            <Link
                :href="route('api-keys.create')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Créer une clé
            </Link>
        </template>

        <template #content>
            <p v-if="apiKeys.length === 0">Aucune clé pour le moment.</p>

            <div
                v-for="apiKey in apiKeys"
                :key="apiKey.uuid"
                class="mb-2"
            >
                {{ apiKey.name }} -
                <code>{{ apiKey.key }}</code> -
                <Link
                    :href="route('api-keys.edit', apiKey.uuid)"
                >
                    Modifier
                </Link> -
                <Link
                    :href="route('api-keys.destroy', apiKey.uuid)"
                    as="button"
                    method="delete"
                    preserve-scroll
                >
                    Supprimer
                </Link>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        props: {
            apiKeys: Array,
        },
        components: {
            MusicLayout,
        },
    }
</script>