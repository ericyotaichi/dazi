<template src="./template.html"></template>

<script>
export default {
  name: "MainDialog",
  data() {
    return {}
  },
  methods: {
    CloseDialog() {
      this.$store.commit("SetDialog", { title: "", content: "", status: false })
    }
  },
  computed: {
    dialog() {
      return this.$store.state.dialog
    }
  }
}
</script>