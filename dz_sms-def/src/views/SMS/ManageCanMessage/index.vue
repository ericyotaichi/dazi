<template src="./template.html"></template>

<script>
import { GetMemberMessageTemplate } from "@/api/member";
import CreateCanMessageDialog from "@/components/ManageSMS/CreateCanMessageDialog";
import EditCanMessageDialog from "@/components/ManageSMS/EditCanMessageDialog";
import DeleteCanMessageDialog from "@/components/ManageSMS/DeleteCanMessageDialog";
export default {
  name: "ManageCanMessage",
  components: {
    CreateCanMessageDialog,
    EditCanMessageDialog,
    DeleteCanMessageDialog,
  },
  data() {
    return {
      can_data: [],
    };
  },
  methods: {
    // 開啟新增視窗
    OpenCreateDialog() {
      this.$refs.CreateCanMessageDialog.Open();
    },
    // 開啟編輯視窗
    OpenEditDialog(item) {
      this.$refs.EditCanMessageDialog.Open(item);
    },
    // 開啟刪除是創
    OpenDeleteDialog(item) {
      this.$refs.DeleteCanMessageDialog.Open(item);
    },
    // 讀取資料
    LoadData() {
      this.can_data = [];
      GetMemberMessageTemplate().then((res) => {
        if (res.code == 200) {
          const tmp_can_data = res.Data;
          tmp_can_data.forEach((item) => {
            this.can_data.push({
              id: item.MessageTemplateID,
              title: item.Title,
              content: item.Content,
            });
          });
        }
      });
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "罐頭訊息管理 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
