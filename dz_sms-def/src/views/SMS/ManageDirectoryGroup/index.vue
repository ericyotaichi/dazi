<template src="./template.html"></template>

<script>
import { GetDirectoryGroup, CreateDirectoryGroup } from "@/api/member";
import CreateDirectoryGroupDialog from "@/components/ManageSMS/CreateDirectoryGroupDialog";
import EditDirectoryGroupDialog from "@/components/ManageSMS/EditDirectoryGroupDialog";
import DeleteDirectoryGroupDialog from "@/components/ManageSMS/DeleteDirectoryGroupDialog";
export default {
  name: "ManageDirectoryGroup",
  components: {
    CreateDirectoryGroupDialog,
    EditDirectoryGroupDialog,
    DeleteDirectoryGroupDialog,
  },
  data() {
    return {
      directory_data: [],
      page: 1,
      data_per_page: 10,
      select_group: [],
    };
  },
  methods: {
    // 開啟新增群組視窗
    OpenCreateDialog() {
      this.$refs.CreateDirectoryGroupDialog.Open();
    },
    // 開啟編輯群組視窗
    OpenEditDialog(item) {
      this.$refs.EditDirectoryGroupDialog.Open(item);
    },
    // 開啟刪除群組視窗
    OpenDeleteDialog() {
      if (this.select_group.length <= 0) {
        this.$store.commit("SetDialog", {
          title: "發生錯誤",
          content: "請至少選擇一個群組",
          status: true,
        });
      } else {
        this.$refs.DeleteDirectoryGroupDialog.Open(this.select_group);
      }
    },
    // 上一頁
    PrevPage() {
      this.page == 1 ? "" : (this.page -= 1);
    },
    // 下一頁
    NextPage() {
      this.page == this.total_page ? "" : (this.page += 1);
    },
    // 選取全部群組
    SelectAll() {
      this.select_group = [];
      this.page_directory_data.forEach((item) => {
        this.select_group.push(item.id);
      });
    },
    // 讀取通訊錄群組資料
    LoadData() {
      this.directory_data = [];
      GetDirectoryGroup().then((res) => {
        if (res.code == 200) {
          const tmp_directory_data = res.Data;
          this.select_group = [];
          if (tmp_directory_data.length <= 0) {
            this.CreateDirectoryGroup();
          } else {
            tmp_directory_data.forEach((item) => {
              this.directory_data.push({
                id: item.ContactGroupID,
                new_time: item.NewTime,
                group_title: item.Title,
                group_length: 6,
              });
            });
          }
        }
      });
    },
    // 新增通訊錄群組
    CreateDirectoryGroup() {
      CreateDirectoryGroup("未分類群組").then((res) => {
        if (res.code == 200) {
          this.LoadData();
        }
      });
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "群組管理 | 大力簡訊 | 商務簡訊平台");
  },
  computed: {
    page_directory_data() {
      return this.directory_data.slice(
        this.page * this.data_per_page - this.data_per_page,
        this.page * this.data_per_page
      );
    },
    total_page() {
      return Math.ceil(this.directory_data.length / this.data_per_page);
    },
  },
};
</script>
