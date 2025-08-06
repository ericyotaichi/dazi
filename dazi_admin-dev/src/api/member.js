import { get, post } from "@/common/request";

export function GetMemberData() {
  return get("admin/member/get");
}
export function CreateMemberData(data) {
  return post("admin/member/create", { Data: data });
}
export function UpdateMemberData(data) {
  return post("admin/member/update", { Data: data });
}
export function DeleteMemberData(id) {
  return get("admin/member/del/" + id);
}

export function GetMemberDailyReportData() {
  return get("admin/reportDaily/GroupByMember");
}
export function GetDailyReportData() {
  return get("admin/reportDaily");
}

export function GetMessageRecordData(data) {
  return post("admin/message/record", { Data: data });
}
export function DeleteMessageRecordData(data) {
  return post("admin/message/record/delete", { Data: { BeforeDate: data } });
}

export function GetInvoiceData() {
  return get("admin/invoice/get");
}
export function UpdateInvoiceData(id, status) {
  return post("admin/invoice/update", {
    Data: {
      ProductOrderID: id,
      InvoiceSend: status,
    },
  });
}

// 點數相關
export function GetMemberPointData(id) {
  return get("admin/point/get/" + id);
}
export function CreateMemberPointInData(data) {
  return post("admin/point/in", { Data: data });
}
export function CreateMemberPointOutData(data) {
  return post("admin/point/out", { Data: data });
}

// 週期性簡訊相關
export function GetScheduleData(id) {
  return get("admin/message/schedule/get/" + id);
}
export function DeleteScheduleData(id) {
  return get("admin/message/schedule/del/" + id);
}

// 通訊錄相關
export function GetDirectoryGroupData(id) {
  return get("admin/contact/group/get/" + id);
}
export function CreateDirectoryGroupData(data) {
  return post("admin/contact/group/create", { Data: data });
}
export function UpdateDirectoryGroupData(data) {
  return post("admin/contact/group/update", { Data: data });
}
export function DeleteDirectoryGroupData(id) {
  return get("admin/contact/group/del/" + id);
}
export function GetContactInfoData(id) {
  return get("admin/contact/get/" + id);
}
export function CreateContactInfoData(data) {
  return post("admin/contact/create", { Data: data });
}
export function UpdateContactInfoData(data) {
  return post("admin/contact/update", { Data: data });
}
export function DeleteContactInfoData(id) {
  return get("admin/contact/del/" + id);
}
