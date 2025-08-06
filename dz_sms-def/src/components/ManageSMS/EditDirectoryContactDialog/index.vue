<template src="./template.html"></template>

<script>
import { UpdateDirectoryContact } from "@/api/member";
import DatePicker from "@/components/SMS/DatePicker/index";
export default {
  name: "EditDirectoryContactDialog",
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
      id: -1,
    };
  },
  methods: {
    // 打開視窗
    Open(item) {
      this.id = item.id;
      this.name = item.name;
      this.group = item.group;
      this.phone = item.phone;
      this.remark = item.remark;
      this.birthday = item.birthday;
      this.dialog = true;
    },
    // 重置資料
    Reset() {
      this.id = -1;
      this.name = "";
      this.group = "";
      this.phone = "";
      this.remark = "";
      this.birthday = "";
      this.dialog = false;
    },
    // 更新通訊錄聯絡人資料
    UpdateDirectoryContact() {
      UpdateDirectoryContact(
        this.id,
        this.name,
        this.phone,
        this.birthday,
        this.remark,
        this.group
      ).then((res) => {
        if (res.code == 200) {
          this.Reset();
          this.$store.commit("SetDialog", {
            title: "更新成功",
            content: "已成功更新通訊錄聯絡人",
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