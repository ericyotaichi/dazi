<template src="./template.html"></template>

<script>
import { UpdateContactInfoData } from "@/api/member";
export default {
  name: "EditContactDialog",
  props: {
    MemberID: {
      require: true,
    },
    group_data: {
      require: true,
    },
  },
  data() {
    return {
      edit_data: {
        Name: "",
        Phone: "",
        Birthday: new Date().Format("yyyy-MM-dd"),
        Mark: "",
        ContactGroupID: -1,
      },
      default_data: {
        Name: "",
        Phone: "",
        Birthday: new Date().Format("yyyy-MM-dd"),
        Mark: "",
        ContactGroupID: -1,
      },
      dialog: false,
      edit_valid: true,
      birthday_menu: false,
      rules: {
        required: (value) => !!value || "此欄位不得留空",
      },
    };
  },
  methods: {
    // 打開視窗
    Open(item) {
      this.dialog = true;
      this.Reset(item);
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 重置資料
    Reset(data = this.default_data) {
      this.$nextTick(() => {
        this.$refs.edit_form.reset();
        this.edit_data = Object.assign({}, data);
        if (this.edit_data.Birthday == "0000-00-00") {
          this.edit_data.Birthday = new Date().Format("yyyy-MM-dd");
        }
      });
    },
    // 更新聯絡人資料
    UpdateContact() {
      this.$refs.edit_form.validate();

      this.$nextTick(() => {
        if (this.edit_valid) {
          const update_data = Object.assign({}, this.edit_data);
          update_data.MemberID = this.MemberID;
          if (typeof update_data.ContactGroupID == "object") {
            update_data.ContactGroupID =
              update_data.ContactGroupID.ContactGroupID;
          }
          UpdateContactInfoData(update_data).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功更新聯絡人",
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