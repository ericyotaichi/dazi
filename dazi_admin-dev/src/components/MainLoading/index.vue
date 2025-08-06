<template src="./template.html"></template>

<script>
export default {
  name: "MainLoading",
  computed: {
    loading() {
      return this.$store.state.main_loading > -1
    }
  }
}
</script>