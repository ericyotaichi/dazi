<template src="./template.html"></template>

<script>
export default {
  name: "ForgotPasswordDialog",
  data() {
    return {
      status: false,
    };
  },
  methods: {
    Open() {
      this.status = true;
    },
    Close() {
      this.status = false;
      this.$router.push("/login");
    },
  },
};
</script>