<template>
    <div class="app-layout">
        <PublicHeader />
        <Transition mode="out-in" name="app-layout-page">
            <main :key="page.component" class="app-layout__main">
                <slot />
            </main>
        </Transition>
        <PublicFooter />
        <MobileNavigation />
        <NotificationList />
        <Modal v-if="!user" v-model:open="modalWarningOpen">
            <p>
                Внимание! Сайт работает в тестовом (демонстрационном) режиме.
                Вся представленная информация, включая изображения и цены, носит исключительно ознакомительный характер и ни при каких условиях не является публичной офертой,
                определяемой положениями статьи 437 Гражданского кодекса РФ.
                Продажа товаров через сайт не осуществляется.
            </p>
        </Modal>
    </div>
</template>

<script lang="ts" setup>
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Modal from '@/components/Modal.vue';
import NotificationList from '@/components/notification/NotificationList.vue';
import MobileNavigation from '@/components/public/MobileNavigation.vue';
import PublicFooter from '@/components/public/PublicFooter.vue';
import PublicHeader from '@/components/public/PublicHeader.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const modalWarningOpen = ref(true);
</script>

<style lang="scss" scoped>
.app-layout-page-enter-active {
    @apply transition-all duration-300 ease-out;
}

.app-layout-page-leave-active {
    @apply transition-all duration-150 ease-in;
}

.app-layout-page-enter-from {
    @apply translate-y-2 opacity-0;
}

.app-layout-page-enter-to {
    @apply translate-y-0 opacity-100;
}

.app-layout-page-leave-to {
    @apply opacity-0;
}
</style>
