<template src="./template.html"></template>

<script>
import { CreateDirectoryGroupData } from "@/api/member";
export default {
  name: "CreateGroupDialog",
  props: {
    MemberID: {
      require: true,
    },
  },
  data() {
    return {
      Title: "",
      dialog: false,
      create_valid: true,
      rules: {
        required: (value) => !!value || "此欄位不得留空",
      },
    };
  },
  methods: {
    // 打開視窗，初始化資料
    Open() {
      this.Title = "";
      this.dialog = true;
    },
    // 關閉視窗，初始化視窗
    Close() {
      this.Title = "";
      this.dialog = false;
    },
    // 新增通訊錄群組
    CreateGroup() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        if (this.create_valid) {
          const create_data = { Title: this.Title, MemberID: this.MemberID };
          CreateDirectoryGroupData(create_data).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功新增通訊錄群組",
              });
            } else {
              this.$store.commit("SetDialog", {
                status: true,
                content: res.Msg,
              });
            }
          });
        }
      });
    },
  },
};
</script>