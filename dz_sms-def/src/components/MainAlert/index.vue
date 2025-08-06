<template src="./template.html"></template>

<script>
export default {
  name: "MainAlert",
  data() {
    return {
      show_intervel: null,
      show_class: "max-h-px overflow-hidden opacity-0"
    }
  },
  methods: {},
  watch: {
    status() {
      if (this.status) {
        this.show_intervel = clearTimeout(this.show_intervel)
        setTimeout(() => {
          this.show_intervel = setTimeout(() => {
            this.$store.commit("SetAlert", { icon: this.icon, content: this.content, status: false })
          }, 3000);
        }, 100)
        this.show_class = "opacity-100 py-10"
      }
      else {
        this.show_class = "opacity-0 py-10"
        this.show_intervel = setTimeout(() => { this.show_class = "max-h-px overflow-hidden opacity-0 py-0" }, 300)
      }
    }
  },
  computed: {
    icon() {
      return this.$store.state.alert.icon
    },
    content() {
      return this.$store.state.alert.content
    },
    status() {
      return this.$store.state.alert.status
    }
  }
}
</script>