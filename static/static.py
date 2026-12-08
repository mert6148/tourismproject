import json
import tkinter as tk
import urllib.error
import urllib.parse
import urllib.request
from tkinter import messagebox, ttk
from typing import Any


class AdminApiError(Exception):
    pass


class TourismAdminClient:
    def __init__(self, base_url: str) -> None:
        parsed = urllib.parse.urlparse(base_url.strip())
        host = (parsed.hostname or "").lower()
        local_hosts = {"localhost", "127.0.0.1", "::1"}

        if parsed.scheme != "https" and host not in local_hosts:
            raise AdminApiError("Use HTTPS for remote admin connections.")
        if (
            parsed.scheme not in {"http", "https"}
            or not host
            or parsed.username is not None
            or parsed.password is not None
            or parsed.query
            or parsed.fragment
        ):
            raise AdminApiError("Enter a valid Laravel site URL.")

        self.base_url = base_url.strip().rstrip("/")
        self.token: str | None = None

    def request(self, method: str, path: str, payload: dict[str, Any] | None = None) -> Any:
        data = json.dumps(payload).encode("utf-8") if payload is not None else None
        headers = {"Accept": "application/json"}
        if data is not None:
            headers["Content-Type"] = "application/json"
        if self.token:
            headers["Authorization"] = f"Bearer {self.token}"

        request = urllib.request.Request(
            f"{self.base_url}/api{path}",
            data=data,
            headers=headers,
            method=method,
        )

        try:
            with urllib.request.urlopen(request, timeout=15) as response:
                body = response.read()
        except urllib.error.HTTPError as error:
            try:
                response_body = json.loads(error.read().decode("utf-8"))
                message = response_body.get("message", "The server rejected the request.")
                if "errors" in response_body:
                    details = "; ".join(
                        f"{field}: {', '.join(messages)}"
                        for field, messages in response_body["errors"].items()
                    )
                    message = f"{message} {details}"
            except (UnicodeDecodeError, json.JSONDecodeError, AttributeError):
                message = f"Request failed with HTTP {error.code}."
            raise AdminApiError(message) from error
        except (urllib.error.URLError, TimeoutError, OSError) as error:
            raise AdminApiError(f"Could not reach the Laravel API: {error}") from error

        if not body:
            return None

        try:
            return json.loads(body.decode("utf-8"))
        except (UnicodeDecodeError, json.JSONDecodeError) as error:
            raise AdminApiError("The API returned an invalid JSON response.") from error

    def login(self, email: str, password: str) -> str:
        response = self.request("POST", "/admin/login", {"email": email, "password": password})
        token = response.get("token") if isinstance(response, dict) else None
        if not token:
            raise AdminApiError("The API did not return an admin token.")
        self.token = token
        return response["user"]["email"]

    def logout(self) -> None:
        if self.token:
            self.request("POST", "/admin/logout")
            self.token = None


FIELD_DEFINITIONS: dict[str, list[tuple[str, str, str]]] = {
    "Destinations": [
        ("name", "Name", "text"),
        ("slug", "Slug", "text"),
        ("country", "Country", "text"),
        ("region", "Region (optional)", "text"),
        ("latitude", "Latitude (optional)", "number"),
        ("longitude", "Longitude (optional)", "number"),
        ("excerpt", "Short description", "multiline"),
        ("description", "Full description", "multiline"),
        ("image_url", "Image URL", "text"),
        ("tag", "Tag (optional)", "text"),
        ("is_featured", "Featured on homepage", "boolean"),
        ("sort_order", "Display order", "integer"),
    ],
    "Tour packages": [
        ("destination_id", "Destination ID", "integer"),
        ("title", "Title", "text"),
        ("slug", "Slug", "text"),
        ("excerpt", "Short description", "multiline"),
        ("description", "Full description", "multiline"),
        ("image_url", "Image URL", "text"),
        ("duration_days", "Duration (days)", "integer"),
        ("price", "Price", "number"),
        ("tag", "Tag (optional)", "text"),
        ("is_featured", "Featured on homepage", "boolean"),
        ("sort_order", "Display order", "integer"),
    ],
}


class RecordDialog(tk.Toplevel):
    def __init__(
        self,
        parent: tk.Misc,
        title: str,
        category: str,
        record: dict[str, Any] | None = None,
    ) -> None:
        super().__init__(parent)
        self.title(title)
        self.geometry("720x680")
        self.minsize(520, 460)
        self.transient(parent)
        self.grab_set()
        self.category = category
        self.result: dict[str, Any] | None = None
        self.record = record or {}
        self.inputs: dict[str, tk.Widget] = {}
        self.boolean_vars: dict[str, tk.BooleanVar] = {}

        container = ttk.Frame(self, padding=16)
        container.pack(fill="both", expand=True)
        canvas = tk.Canvas(container, highlightthickness=0)
        scrollbar = ttk.Scrollbar(container, orient="vertical", command=canvas.yview)
        form = ttk.Frame(canvas)
        form.bind("<Configure>", lambda _event: canvas.configure(scrollregion=canvas.bbox("all")))
        canvas.create_window((0, 0), window=form, anchor="nw")
        canvas.configure(yscrollcommand=scrollbar.set)
        canvas.pack(side="left", fill="both", expand=True)
        scrollbar.pack(side="right", fill="y")

        for row, (key, label, kind) in enumerate(FIELD_DEFINITIONS[category]):
            ttk.Label(form, text=label).grid(row=row, column=0, sticky="nw", padx=(0, 16), pady=6)
            value = self.record.get(key)
            if kind == "boolean":
                variable = tk.BooleanVar(value=bool(value))
                widget: tk.Widget = ttk.Checkbutton(form, variable=variable)
                self.boolean_vars[key] = variable
            elif kind == "multiline":
                widget = tk.Text(form, height=3, width=58, wrap="word")
                if value is not None:
                    widget.insert("1.0", str(value))
            else:
                widget = ttk.Entry(form, width=62)
                if value is not None:
                    widget.insert(0, str(value))
            widget.grid(row=row, column=1, sticky="ew", pady=6)
            self.inputs[key] = widget

        form.columnconfigure(1, weight=1)
        actions = ttk.Frame(container)
        actions.pack(fill="x", pady=(12, 0))
        ttk.Button(actions, text="Cancel", command=self.destroy).pack(side="right")
        ttk.Button(actions, text="Save", command=self.save).pack(side="right", padx=(0, 8))

    def save(self) -> None:
        data: dict[str, Any] = {}
        try:
            for key, _label, kind in FIELD_DEFINITIONS[self.category]:
                widget = self.inputs[key]
                if kind == "boolean":
                    value = self.boolean_vars[key].get()
                elif kind == "multiline":
                    value = widget.get("1.0", "end-1c").strip()  # type: ignore[attr-defined]
                else:
                    value = widget.get().strip()  # type: ignore[attr-defined]

                if kind == "integer":
                    value = int(value) if value else (0 if key == "sort_order" else None)
                elif kind == "number":
                    value = float(value) if value else None
                elif value == "" and key in {"region", "tag"}:
                    value = None
                data[key] = value
        except ValueError:
            messagebox.showerror("Invalid value", "Check integer and numeric fields.", parent=self)
            return

        self.result = data
        self.destroy()


class StatusDialog(tk.Toplevel):
    def __init__(self, parent: tk.Misc, current: str) -> None:
        super().__init__(parent)
        self.title("Update reservation")
        self.transient(parent)
        self.grab_set()
        self.result: str | None = None
        ttk.Label(self, text="Reservation status", padding=(16, 16, 16, 6)).pack(anchor="w")
        self.status = tk.StringVar(value=current)
        ttk.Combobox(
            self,
            textvariable=self.status,
            values=("pending", "confirmed", "cancelled"),
            state="readonly",
        ).pack(fill="x", padx=16, pady=6)
        actions = ttk.Frame(self, padding=16)
        actions.pack(fill="x")
        ttk.Button(actions, text="Cancel", command=self.destroy).pack(side="right")
        ttk.Button(actions, text="Save", command=self.save).pack(side="right", padx=(0, 8))

    def save(self) -> None:
        self.result = self.status.get()
        self.destroy()


class TourismAdminApp:
    RESOURCE_PATHS = {
        "Destinations": "/admin/destinations",
        "Tour packages": "/admin/tours",
        "Reservations": "/admin/reservations",
        "Contact inquiries": "/admin/inquiries",
    }

    COLUMNS = {
        "Destinations": ("id", "slug", "name", "country", "region", "latitude", "longitude"),
        "Tour packages": ("id", "slug", "title", "destination", "price", "duration_days", "is_featured"),
        "Reservations": ("id", "customer_name", "email", "tour", "guests", "preferred_departure_date", "status"),
        "Contact inquiries": ("id", "name", "email", "subject", "created_at"),
    }

    def __init__(self, root: tk.Tk) -> None:
        self.root = root
        self.client: TourismAdminClient | None = None
        self.email = ""
        self.tables: dict[str, ttk.Treeview] = {}
        self.records: dict[str, dict[str, dict[str, Any]]] = {}
        self.show_login()
        self.root.protocol("WM_DELETE_WINDOW", self.close)

    def clear(self) -> None:
        for child in self.root.winfo_children():
            child.destroy()

    def show_login(self) -> None:
        self.root.title("Tourism Admin — Sign in")
        self.root.geometry("440x340")
        self.clear()
        frame = ttk.Frame(self.root, padding=28)
        frame.pack(fill="both", expand=True)
        ttk.Label(frame, text="Tourism Admin", font=("Segoe UI", 18, "bold")).pack(anchor="w", pady=(0, 8))
        ttk.Label(frame, text="Sign in with the configured Laravel admin account.").pack(anchor="w", pady=(0, 18))

        self.url_entry = self.add_login_field(frame, "Laravel site URL", "http://127.0.0.1:8000")
        self.email_entry = self.add_login_field(frame, "Admin email", "")
        self.password_entry = self.add_login_field(frame, "Password", "", show="*")
        self.password_entry.bind("<Return>", lambda _event: self.sign_in())
        self.login_button = ttk.Button(frame, text="Sign in", command=self.sign_in)
        self.login_button.pack(anchor="e", pady=(16, 0))

    @staticmethod
    def add_login_field(
        parent: ttk.Frame,
        label: str,
        initial: str,
        show: str | None = None,
    ) -> ttk.Entry:
        ttk.Label(parent, text=label).pack(anchor="w", pady=(8, 3))
        entry = ttk.Entry(parent, show=show or "")
        if initial:
            entry.insert(0, initial)
        entry.pack(fill="x")
        return entry

    def sign_in(self) -> None:
        self.login_button.configure(state="disabled")
        try:
            self.client = TourismAdminClient(self.url_entry.get())
            self.email = self.client.login(self.email_entry.get().strip(), self.password_entry.get())
        except AdminApiError as error:
            messagebox.showerror("Sign in failed", str(error), parent=self.root)
            self.login_button.configure(state="normal")
            return

        self.password_entry.delete(0, "end")
        self.show_dashboard()

    def show_dashboard(self) -> None:
        self.root.title("Tourism Admin")
        self.root.geometry("1180x720")
        self.clear()

        toolbar = ttk.Frame(self.root, padding=(16, 12))
        toolbar.pack(fill="x")
        ttk.Label(toolbar, text=f"Signed in: {self.email}").pack(side="left")
        ttk.Button(toolbar, text="Sign out", command=self.sign_out).pack(side="right")

        notebook = ttk.Notebook(self.root)
        notebook.pack(fill="both", expand=True, padx=16, pady=(0, 16))
        for category in self.RESOURCE_PATHS:
            self.add_resource_tab(notebook, category)
        self.refresh_all()

    def add_resource_tab(self, notebook: ttk.Notebook, category: str) -> None:
        frame = ttk.Frame(notebook, padding=12)
        notebook.add(frame, text=category)
        table = ttk.Treeview(frame, columns=self.COLUMNS[category], show="headings", selectmode="browse")
        for column in self.COLUMNS[category]:
            table.heading(column, text=column.replace("_", " ").title())
            table.column(column, width=130, minwidth=80)
        table.column("id", width=55, stretch=False)
        table.pack(fill="both", expand=True)
        table.bind("<Double-1>", lambda _event, name=category: self.edit_selected(name))
        self.tables[category] = table
        self.records[category] = {}

        actions = ttk.Frame(frame)
        actions.pack(fill="x", pady=(10, 0))
        ttk.Button(actions, text="Refresh", command=lambda name=category: self.refresh(name)).pack(side="left")
        if category in FIELD_DEFINITIONS:
            ttk.Button(actions, text="Add", command=lambda name=category: self.create_record(name)).pack(side="right")
            ttk.Button(actions, text="Edit", command=lambda name=category: self.edit_selected(name)).pack(side="right", padx=6)
            ttk.Button(actions, text="Delete", command=lambda name=category: self.delete_selected(name)).pack(side="right")
        elif category == "Reservations":
            ttk.Button(actions, text="Change status", command=lambda: self.change_reservation_status()).pack(side="right")
        else:
            ttk.Button(actions, text="Delete inquiry", command=lambda: self.delete_selected(category)).pack(side="right")

    def refresh_all(self) -> None:
        for category in self.RESOURCE_PATHS:
            self.refresh(category)

    def refresh(self, category: str) -> None:
        try:
            response = self.api().request("GET", self.RESOURCE_PATHS[category])
        except AdminApiError as error:
            messagebox.showerror("Could not load records", str(error), parent=self.root)
            return

        data = response.get("data", []) if isinstance(response, dict) else []
        table = self.tables[category]
        table.delete(*table.get_children())
        self.records[category].clear()

        for record in data:
            key = str(record["id"])
            self.records[category][key] = record
            values = self.display_values(category, record)
            table.insert("", "end", iid=key, values=values)

    def display_values(self, category: str, record: dict[str, Any]) -> tuple[Any, ...]:
        if category == "Destinations":
            return tuple(record.get(key, "") for key in self.COLUMNS[category])
        if category == "Tour packages":
            destination = record.get("destination") or {}
            values = dict(record, destination=destination.get("name", ""))
            return tuple(values.get(key, "") for key in self.COLUMNS[category])
        if category == "Reservations":
            tour = record.get("tour_package") or {}
            values = dict(record, tour=tour.get("title", ""))
            return tuple(values.get(key, "") for key in self.COLUMNS[category])
        return tuple(record.get(key, "") for key in self.COLUMNS[category])

    def selected_record(self, category: str) -> dict[str, Any] | None:
        selection = self.tables[category].selection()
        if not selection:
            messagebox.showinfo("Select a record", "Choose a row first.", parent=self.root)
            return None
        return self.records[category].get(selection[0])

    def create_record(self, category: str) -> None:
        dialog = RecordDialog(self.root, f"Add {category.rstrip('s')}", category)
        self.root.wait_window(dialog)
        if dialog.result is None:
            return
        try:
            self.api().request("POST", self.RESOURCE_PATHS[category], dialog.result)
            self.refresh(category)
        except AdminApiError as error:
            messagebox.showerror("Could not create record", str(error), parent=self.root)

    def edit_selected(self, category: str) -> None:
        if category not in FIELD_DEFINITIONS:
            return
        record = self.selected_record(category)
        if record is None:
            return
        dialog = RecordDialog(self.root, f"Edit {category.rstrip('s')}", category, record)
        self.root.wait_window(dialog)
        if dialog.result is None:
            return
        try:
            path = self.resource_identifier(category, record)
            self.api().request("PATCH", f"{self.RESOURCE_PATHS[category]}/{urllib.parse.quote(path, safe='')}", dialog.result)
            self.refresh(category)
        except AdminApiError as error:
            messagebox.showerror("Could not update record", str(error), parent=self.root)

    def delete_selected(self, category: str) -> None:
        record = self.selected_record(category)
        if record is None:
            return
        if not messagebox.askyesno("Confirm deletion", "Delete this record?", parent=self.root):
            return
        try:
            path = self.resource_identifier(category, record)
            self.api().request("DELETE", f"{self.RESOURCE_PATHS[category]}/{urllib.parse.quote(path, safe='')}")
            self.refresh(category)
        except AdminApiError as error:
            messagebox.showerror("Could not delete record", str(error), parent=self.root)

    def change_reservation_status(self) -> None:
        record = self.selected_record("Reservations")
        if record is None:
            return
        dialog = StatusDialog(self.root, record.get("status", "pending"))
        self.root.wait_window(dialog)
        if dialog.result is None:
            return
        try:
            self.api().request(
                "PATCH",
                f"/admin/reservations/{record['id']}",
                {"status": dialog.result},
            )
            self.refresh("Reservations")
        except AdminApiError as error:
            messagebox.showerror("Could not update reservation", str(error), parent=self.root)

    def resource_identifier(self, category: str, record: dict[str, Any]) -> str:
        if category in {"Destinations", "Tour packages"}:
            return str(record["slug"])
        return str(record["id"])

    def api(self) -> TourismAdminClient:
        if self.client is None:
            raise AdminApiError("Sign in before using the admin panel.")
        return self.client

    def sign_out(self) -> None:
        try:
            self.api().logout()
        except AdminApiError as error:
            messagebox.showwarning("Sign out", f"Could not revoke the server token: {error}", parent=self.root)
        self.client = None
        self.show_login()

    def close(self) -> None:
        if self.client and self.client.token:
            try:
                self.client.logout()
            except AdminApiError as error:
                messagebox.showwarning("Sign out", f"Could not revoke the server token: {error}", parent=self.root)
        self.root.destroy()


def main() -> None:
    root = tk.Tk()
    TourismAdminApp(root)
    root.mainloop()


if __name__ == "__main__":
    main()

