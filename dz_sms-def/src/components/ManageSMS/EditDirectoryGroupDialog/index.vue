<template src="./template.html"></template>

<script>
import { UpdateDirectoryGroup } from "@/api/member";
export default {
  name: "EditDirectoryGroupDialog",
  data() {
    return {
      dialog: false,
      id: -1,
      title: "",
    };
  },
  methods: {
    Open(item) {
      this.title = item.group_title;
      this.id = item.id;
      this.dialog = true;
    },
    UpdateDirectoryGroup() {
      UpdateDirectoryGroup(this.id, this.title).then((res) => {
        if (res.code == 200) {
          this.title = "";
          this.id = -1;
          this.dialog = false;
          this.$store.commit("SetDialog", {
            title: "更新成功",
            content: "已成功更新通訊錄群組",
            status: true,
          });
          this.$emit("load-data");
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
};
</script>