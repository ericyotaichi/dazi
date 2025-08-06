<template src='./template.html'></template>

<script>
import { CreateMemberPointOutData } from "@/api/member";
export default {
  name: "PointsDeleteDialog",
  props: {
    loading: {
      type: Boolean,
    },
    MemberID: {
      type: String,
    },
  },
  data() {
    return {
      dialog: false,
      create_valid: false,
      editedItem: {
        MemberID: -1,
        Point: "",
        Remark: "",
      },
      defaultItem: {
        MemberID: -1,
        Point: "",
        Remark: "",
      },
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
        this.editedItem = Object.assign({}, this.defaultItem);
      });
    },
    // 新增點數扣點紀錄
    CreateFormValidate() {
      this.$refs.create_form.validate();
      this.$nextTick(() => {
        const create_data = Object.assign({}, this.editedItem);
        create_data.MemberID = parseInt(this.MemberID);
        CreateMemberPointOutData(create_data).then((res) => {
          if (res.code == 200) {
            this.$emit("load-data");
            this.Close();
            this.$store.commit("SetSnackBar", {
              status: true,
              content: "已成功扣除會員點數",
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