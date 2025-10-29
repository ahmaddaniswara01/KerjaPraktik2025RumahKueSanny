<!-- Card.vue -->
<template>
  <div class="card border-left-{{ bg }} shadow h-100 py-2">
    <div class="card-body">
      <div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-{{ bg }} text-uppercase mb-1">
            {{ title }}
          </div>
          <div class="h5 mb-0 font-weight-bold text-gray-800">{{ value }}</div>
        </div>
        <div class="col-auto">
          <i :class="`fas ${icon} fa-2x text-gray-300`"></i>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: String,
  value: [String, Number],
  icon: String,
  bg: String,
});
</script>
