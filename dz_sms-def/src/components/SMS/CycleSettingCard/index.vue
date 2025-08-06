<template src="./template.html"></template>

<script>
export default {
  name: "CycleSettingCard",
  props: {
    value: {
      require: true,
      type: Object,
    },
  },
  methods: {
    ChangeData(key, val) {
      let tmp_data = Object.assign({}, this.value);
      tmp_data[key] = val;
      this.$emit("input", tmp_data);
    },
  },
};
</script>