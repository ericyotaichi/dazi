<template src="./template.html"></template>

<script>
import { GetDirectoryGroup, GetDirectoryContact } from "@/api/member";
import CreateDirectoryContactDialog from "@/components/ManageSMS/CreateDirectoryContactDialog";
import EditDirectoryContactDialog from "@/components/ManageSMS/EditDirectoryContactDialog";
import DeleteDirectoryContactDialog from "@/components/ManageSMS/DeleteDirectoryContactDialog";
export default {
  name: "ManageDirectoryContact",
  components: {
    CreateDirectoryContactDialog,
    EditDirectoryContactDialog,
    DeleteDirectoryContactDialog,
  },
  data() {
    return {
      directory_data: [],
      group_list: [],
      page: 1,
      data_per_page: 10,
      group_key: "all",
      search_key: "",
    };
  },
  methods: {
    // 打開新增通訊錄視窗
    OpenCreateDialog() {
      this.$refs.CreateDirectoryContactDialog.Open();
    },
    // 打開編輯通訊錄視窗
    OpenEditDialog(item) {
      this.$refs.EditDirectoryContactDialog.Open(item);
    },
    // 打開刪除通訊錄視窗
    OpenDeleteDialog(item) {
      this.$refs.DeleteDirectoryContactDialog.Open(item);
    },
    // 上一頁
    PrevPage() {
      this.page == 1 ? "" : (this.page -= 1);
    },
    // 下一頁
    NextPage() {
      this.page == this.total_page ? "" : (this.page += 1);
    },
    // 取得群組名稱
    GetGroupName(val) {
      let group = this.group_list.filter((item) => item.id == val);
      return group.length > 0 ? group[0].group_title : "";
    },
    //取得通訊錄群組資料
    LoadGroupData() {
      this.group_list = [];
      GetDirectoryGroup().then((res) => {
        if (res.code == 200) {
          const tmp_group_data = res.Data;
          tmp_group_data.forEach((item) => {
            this.group_list.push({
              id: item.ContactGroupID,
              new_time: item.NewTime,
              group_title: item.Title,
              group_length: 6,
            });
          });
          this.group_key = this.group_list[0].id;
          this.LoadContactData();
        }
      });
    },
    //取得指定群組中的聯絡人資料
    LoadContactData() {
      this.directory_data = [];
      GetDirectoryContact(this.group_key).then((res) => {
        if (res.code == 200) {
          const tmp_directory_data = res.Data;
          tmp_directory_data.forEach((item) => {
            this.directory_data.push({
              id: item.ContactID,
              name: item.Name,
              phone: item.Phone,
              group: item.ContactGroupID,
              birthday: item.Birthday,
              remark: item.Mark,
            });
          });
        }
      });
    },
  },
  created() {
    this.LoadGroupData();
    this.$PageInit(this, "聯絡人管理 | 大力簡訊 | 商務簡訊平台");
  },
  watch: {
    group_key() {
      this.page = 1;
      this.LoadContactData();
    },
  },
  computed: {
    filter_directory_data() {
      let data =
        this.group_key == "all"
          ? this.directory_data
          : this.directory_data.filter((item) => item.group == this.group_key);

      return this.search_key == ""
        ? data
        : data.filter(
            (item) =>
              item.name.indexOf(this.search_key) != -1 ||
              item.phone.indexOf(this.search_key) != -1
          );
    },
    page_directory_data() {
      return this.filter_directory_data.slice(
        this.page * this.data_per_page - this.data_per_page,
        this.page * this.data_per_page
      );
    },
    total_page() {
      return Math.ceil(this.filter_directory_data.length / this.data_per_page);
    },
  },
};
</script>
