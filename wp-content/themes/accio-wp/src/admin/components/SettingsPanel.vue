<script setup lang="ts">
defineProps<{ version: string; environment: string }>();
</script>

<template>
  <div class="tw:mt-4 tw:max-w-xl tw:rounded tw:border tw:border-gray-300 tw:bg-white tw:p-4">
    <p class="tw:m-0 tw:font-semibold">Vue is running inside wp-admin.</p>
    <p class="tw:mb-0 tw:text-sm tw:text-gray-600">
      Theme v{{ version }} &middot; {{ environment }}
    </p>
  </div>
</template>
