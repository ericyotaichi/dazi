<template src="./template.html"></template>

<script>
import { CreateDirectoryContact } from "@/api/member";
import DatePicker from "@/components/SMS/DatePicker/index";
export default {
  name: "CreateDirectoryContactDialog",
  components: {
    DatePicker,
  },
  props: {
    group_list: {
      require: true,
      type: Array,
    },
  },
  data() {
    return {
      dialog: false,
      name: "",
      group: "",
      phone: "",
      remark: "",
      birthday: "",
    };
  },
  methods: {
    // 打開視窗
    Open(action = true) {
      this.name = "";
      this.group = this.group_list[0].id;
      this.phone = "";
      this.remark = "";
      this.birthday = new Date().Format("yyyy-MM-dd");
      this.dialog = action;
    },
    // 新增聯絡人資料
    CreateDirectoryData() {
      CreateDirectoryContact(
        this.group,
        this.name,
        this.phone,
        this.birthday,
        this.remark
      ).then((res) => {
        if (res.code == 200) {
          this.Open(false);
          this.$store.commit("SetDialog", {
            title: "新增成功",
            content: "已成功新增通訊錄聯絡人",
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