<template src="./template.html"></template>

<script>
import { UpdateDirectoryGroupData } from "@/api/member";
export default {
  name: "EditGroupDialog",
  data() {
    return {
      Title: "",
      ContactGroupID: -1,
      dialog: false,
      edit_valid: true,
      rules: {
        required: (value) => !!value || "此欄位不得留空",
      },
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.Title = item.Title;
      this.ContactGroupID = item.ContactGroupID;
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.Title = "";
      this.ContactGroupID = -1;
      this.dialog = false;
    },
    // 更新通訊錄群組資料
    UpdateGroup() {
      this.$refs.edit_form.validate();

      this.$nextTick(() => {
        const update_data = {
          Title: this.Title,
          ContactGroupID: this.ContactGroupID,
        };
        UpdateDirectoryGroupData(update_data).then((res) => {
          if (res.code == 200) {
            this.$emit("load-data");
            this.Close();
            this.$store.commit("SetSnackBar", {
              status: true,
              content: "已成功更新通訊錄群組",
            });
          } else {
            this.$store.commit("SetDialog", {
              status: true,
              content: res.Msg,
            });
          }
        });
      });
    },
  },
};
</script>