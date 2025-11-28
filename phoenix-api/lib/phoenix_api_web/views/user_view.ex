defmodule PhoenixApiWeb.UserView do
  def render("index.json", %{users: users}) do
    Enum.map(users, &render("user.json", %{user: &1}))
  end

  def render("show.json", %{user: user}) do
    render("user.json", %{user: user})
  end

  def render("user.json", %{user: user}) do
    %{
      id: user.id,
      first_name: user.first_name,
      last_name: user.last_name,
      birthdate: user.birthdate,
      gender: user.gender
    }
  end
end
