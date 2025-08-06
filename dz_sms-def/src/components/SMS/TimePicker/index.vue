<template src="./template.html"></template>

<script>
export default {
  name: "TimePicker",
  props: {
    value: {
      require: true,
    },
  },
  data() {
    return {
      hour: "12",
      min: "00",
    };
  },
  methods: {
    ReturnTime() {
      return this.hour + ":" + this.min;
    },
  },
  watch: {
    hour() {
      this.$emit("input", this.hour + ":" + this.min);
    },
    min() {
      this.$emit("input", this.hour + ":" + this.min);
    },
  },
  mounted() {},
};
</script>