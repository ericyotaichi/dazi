<template src="./template.html"></template>

<script>
import { CreateContactInfoData } from "@/api/member";
export default {
  name: "CreateContactDialog",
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
      create_valid: true,
      birthday_menu: false,
      rules: {
        required: (value) => !!value || "此欄位不得留空",
      },
    };
  },
  methods: {
    // 打開視窗
    Open() {
      this.dialog = true;
      this.Reset();
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.Reset();
    },
    // 重置資料
    Reset() {
      this.$nextTick(() => {
        this.$refs.create_form.reset();
        this.edit_data = Object.assign({}, this.default_data);
        this.birthday_menu = false;
      });
    },
    // 新增聯絡人資料
    CreateContact() {
      this.$refs.create_form.validate();

      this.$nextTick(() => {
        if (this.create_valid) {
          const create_data = Object.assign({}, this.edit_data);
          create_data.MemberID = this.MemberID;
          create_data.ContactGroupID =
            create_data.ContactGroupID.ContactGroupID;
          CreateContactInfoData(create_data).then((res) => {
            if (res.code == 200) {
              this.$emit("load-data");
              this.Close();
              this.$store.commit("SetSnackBar", {
                status: true,
                content: "已成功新增聯絡人",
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