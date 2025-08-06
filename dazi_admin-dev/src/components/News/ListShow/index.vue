<template src="./template.html"></template>

<script>
import draggable from "vuedraggable";
export default {
  name: "NewsListShow",
  props: {
    filter_data: {
      require: true,
      type: Object,
    },
    value: {
      require: true,
      type: Array,
    },
    key_word: {
      require: true,
      type: String,
    },
  },
  components: {
    draggable,
  },
  data() {
    return {
      headers: [
        { text: "", value: "" },
        {
          text: "文章標題",
          align: "start",
          sortable: false,
          value: "name",
        },
        { text: "上架時間", value: "create_time" },
        { text: "動作", value: "action" },
      ],
    };
  },
  computed: {
    filter_value: {
      get() {
        {
          let data = JSON.parse(JSON.stringify(this.value));
          if (this.key_word != "") {
            data = data.filter(
              (item) =>
                item.Title.indexOf(this.key_word) != -1 ||
                item.Content.indexOf(this.key_word) != -1
            );
          }
          return data;
        }
      },
      set(val) {
        this.$emit("input", val);
        this.$emit("update-sort");
      },
    },
  },
};
</script>

<style >
.page__grab-icon {
  cursor: grab;
}
</style>