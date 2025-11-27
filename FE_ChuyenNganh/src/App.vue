<template>
  <div id="app"> <component :is="layout">
          <router-view></router-view>
      </component>

      <ChatBot /> 
  </div>
</template>

<script>
// 1. Import ChatBot
import ChatBot from '@/components/ChatBox/index.vue'; 

const default_layout = "default";

export default {
  // 2. Khai báo component
  components: {
    ChatBot
  },
  computed: {
    layout() {
      return (this.$route.meta.layout || default_layout) + "-layout";
    },
  },
};
</script>