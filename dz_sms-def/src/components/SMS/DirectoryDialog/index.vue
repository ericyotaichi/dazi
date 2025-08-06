<template src="./template.html"></template>

<script>
import {
  GetDirectoryGroup,
  GetDirectoryContact,
  GetDirectoryGroupPhone,
  CreateDirectoryGroup,
} from "@/api/member";
export default {
  name: "DirectoryDialog",
  data() {
    return {
      dialog: false,
      directory_data: [],
      active_numbers: [],
    };
  },
  methods: {
    // 開啟視窗，讀取資料
    Open() {
      this.LoadData();
      this.active_numbers = [];
      this.directory_data.forEach((item) => {
        item.checked = false;
        item.open_list = false;
      });
      this.dialog = true;
    },
    // 收合通訊錄群組
    ToggleList(index) {
      if (this.directory_data[index].open_list) {
        this.directory_data[index].open_list = false;
      } else {
        if (this.directory_data[index].list.length <= 0) {
          this.LoadContactData(
            this.directory_data[index],
            this.directory_data[index].id,
            this.directory_data[index].checked
          );
        }
        this.directory_data[index].open_list = true;
      }
    },
    // 取得群組樣式
    ListClass(index) {
      return this.directory_data[index].open_list
        ? "max-h-screen py-2"
        : "max-h-px";
    },
    // 選取群組
    ChooseList(item) {
      if (item.list.length > 0) {
        let number_array = [];
        let vm = this;
        item.list.forEach((item) => {
          number_array.push(item.phone);
        });
        if (item.checked) {
          //勾選
          vm.active_numbers = vm.active_numbers.concat(
            number_array.filter(function (v) {
              return !(vm.active_numbers.indexOf(v) > -1);
            })
          );
        } else {
          //取消勾選
          vm.active_numbers = vm.active_numbers.filter(function (v) {
            return number_array.indexOf(v) == -1;
          });
        }
      }
    },
    // 選取全部群組
    ChooseAllGroup() {
      this.directory_data.forEach((group) => {
        group.checked = true;
      });
    },
    // 取消選取全部群組
    CancelAllGroup() {
      this.directory_data.forEach((group) => {
        group.checked = false;
      });
      this.active_numbers = [];
    },
    // 讀取通訊錄群組資料
    LoadData() {
      this.directory_data = [];
      GetDirectoryGroup().then((res) => {
        if (res.code == 200) {
          // 如果完全沒有通訊錄群組，則新建一個未分類群組
          if (res.Data.length <= 0) {
            this.CreateDirectoryGroup();
          } else {
            res.Data.forEach((item) => {
              this.directory_data.push({
                id: item.ContactGroupID,
                new_time: item.NewTime,
                group_title: item.Title,
                open_list: false,
                checked: false,
                list: [],
              });
            });
          }
        }
      });
    },
    // 取得指定通訊錄群組中的聯絡人
    LoadContactData(group, key, check = false) {
      GetDirectoryContact(key).then((res) => {
        if (res.code == 200) {
          res.Data.forEach((item) => {
            group.list.push({
              id: item.ContactID,
              name: item.Name,
              phone: item.Phone,
            });

            //若有點擊選取，則篩選尚未選取的號碼加入選取清單
            if (check) {
              let number_array = [];
              group.list.forEach((item) => {
                if (this.active_numbers.indexOf(item.phone) == -1) {
                  number_array.push(item.phone);
                }
              });
              this.active_numbers = [...this.active_numbers, ...number_array];
            }
          });
        }
      });
    },
    // 讀取選取群組的電話，與選取的號碼一起回傳父組件
    LoadCheckGroupData() {
      let ids = [];
      this.directory_data.forEach((group) => {
        group.checked ? ids.push(group.id) : "";
      });

      if (ids.length > 0) {
        GetDirectoryGroupPhone(ids).then((res) => {
          if (res.code == 200) {
            // 篩選尚未選取的號碼
            const phone_list = res.Phone.filter(
              (phone) => this.active_numbers.indexOf(phone) == -1
            );
            this.active_numbers = [...this.active_numbers, ...phone_list];
            // 過濾重複號碼
            this.active_numbers = [...new Set(this.active_numbers)];
            this.$emit("append-number", this.active_numbers);
            this.active_numbers = [];
            this.dialog = false;
          } else {
            this.$store.commit("SetDialog", {
              status: true,
              title: "發生錯誤",
              content: res.Msg,
            });
          }
        });
      }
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
  watch: {
    dialog() {
      this.dialog ? "" : (this.active_numbers = []);
    },
    // 當群組中所有號碼都被選取時，設定群組全選狀態
    active_numbers() {
      this.directory_data.forEach((group) => {
        let allCheck = true;
        group.list.forEach((item) => {
          this.active_numbers.filter((number) => number == item.phone).length <=
          0
            ? (allCheck = false)
            : "";
        });
        allCheck && group.list.length > 0
          ? (group.checked = true)
          : (group.checked = false);
      });
    },
  },
};
</script>